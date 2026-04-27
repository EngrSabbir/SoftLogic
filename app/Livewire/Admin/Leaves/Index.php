<?php

namespace App\Livewire\Admin\Leaves;

use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeavePolicy;
use App\Models\LeaveRequest;
use App\Models\LeaveRequestHistory;
use App\Models\User;
use App\Notifications\LeaveRequestStatusChanged;
use App\Notifications\NewLeaveRequestSubmitted;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Livewire\Attributes\Computed;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $search = '';
    public $type = 'annual';
    public $start_date;
    public $end_date;
    public $reason;
    public $activeTab = 'requests';
    public $actionComments = [];

    protected $rules = [
        'type' => 'required|string|in:annual,sick,casual,other',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'reason' => 'required|string|max:500',
    ];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    #[Computed]
    public function leaveRequests()
    {
        $query = LeaveRequest::with(['employee', 'policy', 'manager', 'approver']);
        $user = Auth::user();

        if ($user && $user->isEmployee()) {
            $employee = Employee::where('email', $user->email)->first();
            if (! $employee) {
                return $query->whereNull('id')->paginate(10);
            }
            $query->where('employee_id', $employee->id);
        } elseif ($user && ! $user->isSuperAdmin()) {
            $companyId = session('company_id');
            $query->whereHas('employee.designation.department', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            });
        }

        if ($this->search) {
            $query->whereHas('employee', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        return $query->orderByDesc('created_at')->paginate(10);
    }

    #[Computed]
    public function leaveBalances()
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            return collect();
        }

        $employee = Employee::where('email', $user->email)->first();
        if (! $employee) {
            return collect();
        }

        return LeaveBalance::with('policy')
            ->where('employee_id', $employee->id)
            ->where('year', Carbon::parse($this->start_date ?? now())->year)
            ->get();
    }

    #[Computed]
    public function calendarEvents()
    {
        $query = LeaveRequest::with(['employee']);
        $companyId = session('company_id');
        $user = Auth::user();

        if ($user && $user->isEmployee()) {
            $employee = Employee::where('email', $user->email)->first();
            if (! $employee) {
                return collect();
            }
            $query->where('employee_id', $employee->id);
        } elseif (! $user->isSuperAdmin()) {
            $query->whereHas('employee.designation.department', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            });
        }

        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        return $query->where('status', 'approved')
            ->where(function ($q) use ($monthStart, $monthEnd) {
                $q->whereBetween('start_date', [$monthStart, $monthEnd])
                    ->orWhereBetween('end_date', [$monthStart, $monthEnd])
                    ->orWhere(function ($q) use ($monthStart, $monthEnd) {
                        $q->where('start_date', '<', $monthStart)
                            ->where('end_date', '>', $monthEnd);
                    });
            })
            ->orderBy('start_date')
            ->get();
    }

    public function requestLeave()
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            abort(403);
        }

        $employee = Employee::where('email', $user->email)->first();

        if (! $employee) {
            session()->flash('error', __('Employee profile not found.'));
            return;
        }

        $this->validate();
        $this->ensureDefaultPolicies();

        $start = Carbon::parse($this->start_date);
        $end = Carbon::parse($this->end_date);
        $requestedDays = $start->diffInDays($end) + 1;
        $policy = $this->resolvePolicy($user, $this->type);

        if (! $policy) {
            session()->flash('error', __('No leave policy configured for this request type.'));
            return;
        }

        $balance = LeaveBalance::firstOrCreate(
            [
                'employee_id' => $employee->id,
                'leave_policy_id' => $policy->id,
                'year' => $start->year,
            ],
            [
                'total_days' => $policy->max_days,
                'used_days' => 0,
            ]
        );

        $balance->total_days = $policy->max_days;
        $balance->save();

        if ($balance->remaining_days < $requestedDays) {
            session()->flash('error', __('You do not have enough leave balance for this request.'));
            return;
        }

        $managerId = $employee->designation?->department?->manager?->id;

        $leave = LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_policy_id' => $policy->id,
            'manager_id' => $managerId,
            'type' => $this->type,
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'reason' => $this->reason,
            'requested_days' => $requestedDays,
            'status' => 'pending',
        ]);

        $this->createHistory($leave, 'pending', __('Leave request submitted.'));
        Notification::send($this->leaveApprovers(), new NewLeaveRequestSubmitted($leave));

        $this->reset(['type', 'start_date', 'end_date', 'reason']);
        session()->flash('success', __('Leave request submitted successfully.'));
        $this->resetPage();
    }

    public function approve(int $id): void
    {
        $this->updateStatus($id, 'approved');
    }

    public function reject(int $id): void
    {
        $this->updateStatus($id, 'rejected');
    }

    protected function updateStatus(int $id, string $status): void
    {
        if (! $this->canManageLeaveRequests()) {
            abort(403);
        }

        $leave = LeaveRequest::with(['employee', 'policy'])->find($id);
        if (! $leave || $leave->status !== 'pending') {
            return;
        }

        if ($status === 'approved') {
            $balance = LeaveBalance::firstOrCreate([
                'employee_id' => $leave->employee_id,
                'leave_policy_id' => $leave->policy_id,
                'year' => Carbon::parse($leave->start_date)->year,
            ], [
                'total_days' => $leave->policy?->max_days ?? 0,
                'used_days' => 0,
            ]);

            if ($balance->remaining_days < $leave->requested_days) {
                session()->flash('error', __('Leave approval failed because leave balance is insufficient.'));
                return;
            }

            $balance->used_days += $leave->requested_days;
            $balance->save();
        }

        $leave->status = $status;
        $leave->approved_by = Auth::id();
        $leave->approved_at = now();
        $leave->admin_comment = $this->actionComments[$id] ?? null;
        $leave->save();

        $this->createHistory($leave, $status, $this->actionComments[$id] ?? __('No comment provided.'));

        $employeeUser = User::where('email', $leave->employee->email)->first();
        if ($employeeUser) {
            Notification::send($employeeUser, new LeaveRequestStatusChanged($leave));
        }

        session()->flash('success', __('Leave request :status.', ['status' => $status]));
    }

    protected function createHistory(LeaveRequest $leave, string $status, ?string $comment = null): void
    {
        LeaveRequestHistory::create([
            'leave_request_id' => $leave->id,
            'changed_by' => Auth::id(),
            'status' => $status,
            'comment' => $comment,
        ]);
    }

    protected function resolvePolicy($user, string $type): ?LeavePolicy
    {
        if (! Schema::hasTable('leave_policies')) {
            return null;
        }

        $companyId = session('company_id');

        return LeavePolicy::where('leave_type', $type)
            ->where('is_active', true)
            ->where('company_id', $companyId)
            ->where(function ($query) use ($user) {
                $query->whereNull('role')
                    ->orWhere('role', $user->role);
            })
            ->first();
    }

    protected function leaveApprovers()
    {
        $companyId = session('company_id');

        return User::where(function ($query) use ($companyId) {
                $query->where('role', 'super_admin');

                if ($companyId) {
                    $query->orWhereHas('companies', function ($q) use ($companyId) {
                        $q->where('companies.id', $companyId);
                    });
                }
            })
            ->orWhereIn('role', ['admin', 'hr_admin'])
            ->get();
    }

    protected function ensureDefaultPolicies(): void
    {
        if (! Schema::hasTable('leave_policies')) {
            return;
        }

        $defaults = [
            ['name' => 'Annual Leave', 'leave_type' => 'annual', 'role' => 'employee', 'max_days' => 20],
            ['name' => 'Sick Leave', 'leave_type' => 'sick', 'role' => 'employee', 'max_days' => 10],
            ['name' => 'Casual Leave', 'leave_type' => 'casual', 'role' => 'employee', 'max_days' => 8],
            ['name' => 'Other Leave', 'leave_type' => 'other', 'role' => 'employee', 'max_days' => 5],
        ];

        foreach ($defaults as $policy) {
            LeavePolicy::firstOrCreate([
                'leave_type' => $policy['leave_type'],
                'role' => $policy['role'],
            ], $policy);
        }
    }

    public function canManageLeaveRequests(): bool
    {
        $user = Auth::user();

        return $user && ($user->isSuperAdmin() || $user->isAdmin() || $user->isHrAdmin() || $user->isAccountAdmin());
    }

    public function exportCsv()
    {
        return redirect()->route('leaves.export.csv');
    }

    public function exportPdf()
    {
        return redirect()->route('leaves.export.pdf');
    }

    public function render()
    {
        $this->ensureDefaultPolicies();

        return view('livewire.admin.leaves.index', [
            'leaveBalances' => $this->leaveBalances,
            'calendarEvents' => $this->calendarEvents,
            'leaveRequests' => $this->leaveRequests,
        ]);
    }
}
