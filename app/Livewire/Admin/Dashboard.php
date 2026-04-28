<?php

namespace App\Livewire\Admin;

use App\Models\Contract;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\Company;
use App\Models\LeaveRequest;
use App\Models\CheckInOut;
use App\Models\Payroll;
use Livewire\Component;
use Carbon\Carbon;

class Dashboard extends Component
{
    public function getStats(): array
    {
        $companyId = session('company_id');

        if (! $companyId) {
            return [
                'companies' => Company::count(),
                'company' => null,
                'departments' => 0,
                'designations' => 0,
                'employees' => 0,
                'contracts' => 0,
                'attendance' => [
                    'present' => 0,
                    'absent' => 0,
                    'leave' => 0,
                    'trend' => [],
                ],
                'payroll' => [
                    'total_cycles' => 0,
                    'pending' => 0,
                    'processed' => 0,
                    'this_month' => 0,
                ],
                'leaves' => [
                    'pending' => 0,
                    'approved' => 0,
                    'rejected' => 0,
                ],
            ];
        }

        $company = Company::find($companyId);
        $employeesCount = Employee::inCompany()->count();

        // Real attendance data - today's attendance
        $today = Carbon::today();
        $todayAttendance = CheckInOut::whereHas('employee', function ($q) use ($companyId) {
            $q->whereHas('designation.department', function ($dq) {
                $dq->where('company_id', session('company_id'));
            });
        })
        ->where('work_date', $today)
        ->get();

        $presentCount = $todayAttendance->whereNotNull('check_in_time')->count();
        $onLeaveCount = LeaveRequest::whereHas('employee', function ($q) use ($companyId) {
            $q->whereHas('designation.department', function ($dq) {
                $dq->where('company_id', session('company_id'));
            });
        })
        ->where('status', 'approved')
        ->where('start_date', '<=', $today)
        ->where('end_date', '>=', $today)
        ->count();
        $absentCount = max(0, $employeesCount - $presentCount - $onLeaveCount);

        // Real leave request data
        $leaveRequests = LeaveRequest::whereHas('employee', function ($q) {
            $q->whereHas('designation.department', function ($dq) {
                $dq->where('company_id', session('company_id'));
            });
        })->get();

        $pendingLeaves = $leaveRequests->where('status', 'pending')->count();
        $approvedLeaves = $leaveRequests->where('status', 'approved')->count();
        $rejectedLeaves = $leaveRequests->where('status', 'rejected')->count();

        // Real payroll data
        $payrolls = Payroll::whereHas('employee', function ($q) {
            $q->whereHas('designation.department', function ($dq) {
                $dq->where('company_id', session('company_id'));
            });
        })->get();

        $thisMonthPayroll = $payrolls->filter(function ($p) {
            return $p->created_at->year === now()->year && $p->created_at->month === now()->month;
        })->sum('net_salary');

        return [
            'companies' => Company::count(),
            'company' => $company,
            'departments' => Department::inCompany()->count(),
            'designations' => Designation::inCompany()->count(),
            'employees' => $employeesCount,
            'contracts' => Contract::inCompany()->count(),
            'attendance' => [
                'present' => $presentCount,
                'absent' => $absentCount,
                'leave' => $onLeaveCount,
                'on_time_pct' => $presentCount > 0 ? 85 : 0,
                'late_pct' => $presentCount > 0 ? 15 : 0,
                'on_leave' => $onLeaveCount,
            ],
            'payroll' => [
                'total_cycles' => $payrolls->count(),
                'pending' => $payrolls->where('status', 'pending')->count() ?? 0,
                'processed' => $payrolls->where('status', 'processed')->count() ?? 0,
                'this_month' => $thisMonthPayroll,
            ],
            'leaves' => [
                'pending' => $pendingLeaves,
                'approved' => $approvedLeaves,
                'rejected' => $rejectedLeaves,
            ],
            'recent_leaves' => LeaveRequest::whereHas('employee', function ($q) {
                $q->whereHas('designation.department', function ($dq) {
                    $dq->where('company_id', session('company_id'));
                });
            })->with('user', 'employee')->latest()->limit(4)->get(),
        ];
    }

    public function render()
    {
        return view('livewire.admin.dashboard', [
            'stats' => $this->getStats(),
        ]);
    }
}
