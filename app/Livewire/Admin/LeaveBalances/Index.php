<?php

namespace App\Livewire\Admin\LeaveBalances;

use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\Employee;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $year;
    public $selectedEmployee = null;

    public function mount()
    {
        $this->year = now()->year;
    }

    public function selectEmployee($employeeId)
    {
        $this->selectedEmployee = $employeeId;
    }

    public function clearSelection()
    {
        $this->selectedEmployee = null;
    }

    public function getLeaveRequests($employeeId, $leaveTypeId)
    {
        return LeaveRequest::where('employee_id', $employeeId)
            ->where('leave_type_id', $leaveTypeId)
            ->where(function ($query) {
                $query->where('status', 'pending')
                    ->orWhere('status', 'approved');
            })
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getTotalAppliedDays($employeeId, $leaveTypeId)
    {
        return LeaveRequest::where('employee_id', $employeeId)
            ->where('leave_type_id', $leaveTypeId)
            ->where(function ($query) {
                $query->where('status', 'pending')
                    ->orWhere('status', 'approved');
            })
            ->sum('days_requested');
    }

    public function getPendingRequestsCount($employeeId, $leaveTypeId)
    {
        return LeaveRequest::where('employee_id', $employeeId)
            ->where('leave_type_id', $leaveTypeId)
            ->where('status', 'pending')
            ->count();
    }

    public function render()
    {
        $user = auth()->user();
        $balancesQuery = LeaveBalance::inCompany()->where('year', $this->year)->with(['employee', 'leaveType']);

        // If user is not HR Admin, show only their own balances
        if (!$user->isHrAdmin()) {
            $employee = Employee::where('email', $user->email)->inCompany()->first();
            if (!$employee) {
                return view('livewire.admin.leave-balances.index', [
                    'balances' => collect(),
                    'selectedBalance' => null,
                    'leaveRequests' => [],
                ]);
            }
            $balancesQuery->where('employee_id', $employee->id);
        }

        $balances = $balancesQuery->paginate(15);

        $selectedBalance = null;
        $leaveRequests = [];

        if ($this->selectedEmployee) {
            $selectedBalance = LeaveBalance::find($this->selectedEmployee);
            if ($selectedBalance) {
                // Verify access: employees can only view their own, admins can view all
                if (!$user->isHrAdmin()) {
                    $employee = Employee::where('email', $user->email)->inCompany()->first();
                    if (!$employee || $selectedBalance->employee_id !== $employee->id) {
                        $selectedBalance = null;
                    }
                }
                if ($selectedBalance) {
                    $leaveRequests = $this->getLeaveRequests($selectedBalance->employee_id, $selectedBalance->leave_type_id);
                }
            }
        }

        return view('livewire.admin.leave-balances.index', [
            'balances' => $balances,
            'selectedBalance' => $selectedBalance,
            'leaveRequests' => $leaveRequests,
        ]);
    }
}
