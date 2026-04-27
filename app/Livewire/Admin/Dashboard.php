<?php

namespace App\Livewire\Admin;

use App\Models\Contract;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\Company;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Salary;
use App\Models\Shift;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public function getStats(): array
    {
        $user = Auth::user();

        if ($user && $user->isEmployee()) {
            return $this->getEmployeeStats($user);
        }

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
                'recruitment' => [
                    'open_roles' => 0,
                    'candidates' => 0,
                ],
            ];
        }

        $company = Company::find($companyId);
        $employeesCount = Employee::inCompany()->count();

        return [
            'companies' => Company::count(),
            'company' => $company,
            'departments' => Department::inCompany()->count(),
            'designations' => Designation::inCompany()->count(),
            'employees' => $employeesCount,
            'contracts' => Contract::inCompany()->count(),
            // Placeholder attendance data; replace with real queries when available
            'attendance' => [
                'present' => max(0, min($employeesCount, (int) floor($employeesCount * 0.82))),
                'absent' => max(0, min($employeesCount, (int) floor($employeesCount * 0.08))),
                'leave' => max(0, min($employeesCount, (int) floor($employeesCount * 0.05))),
                'trend' => collect(range(1, 7))->map(function ($day) use ($employeesCount) {
                    $base = max(0, $employeesCount - rand(0, (int) floor($employeesCount * 0.3)));
                    return [
                        'label' => now()->subDays(7 - $day)->format('D'),
                        'value' => $base,
                    ];
                }),
            ],
            // Placeholder payroll summary; swap with actual aggregates once available
            'payroll' => [
                'total_cycles' => 12,
                'pending' => 2,
                'processed' => 10,
                'this_month' => $employeesCount * 5000,
            ],
            'leaves' => [
                'pending' => LeaveRequest::whereHas('employee.designation.department', function ($query) use ($companyId) {
                    $query->where('company_id', $companyId);
                })->where('status', 'pending')->count(),
                'approved' => LeaveRequest::whereHas('employee.designation.department', function ($query) use ($companyId) {
                    $query->where('company_id', $companyId);
                })->where('status', 'approved')->count(),
                'rejected' => LeaveRequest::whereHas('employee.designation.department', function ($query) use ($companyId) {
                    $query->where('company_id', $companyId);
                })->where('status', 'rejected')->count(),
            ],
            'shifts' => [
                'total_shifts' => Shift::where('company_id', $companyId)->count(),
                'scheduled_today' => Shift::where('company_id', $companyId)
                    ->where('shift_date', now()->toDateString())
                    ->count(),
                'upcoming_week' => Shift::where('company_id', $companyId)
                    ->whereBetween('shift_date', [now()->toDateString(), now()->addDays(7)->toDateString()])
                    ->count(),
                'pending_swaps' => \App\Models\ShiftSwap::where('company_id', $companyId)
                    ->where('status', 'pending')
                    ->count(),
            ],
            // Placeholder recruitment data
            'recruitment' => [
                'open_roles' => 4,
                'candidates' => 18,
            ],
        ];
    }

    private function getEmployeeStats($user): array
    {
        $employee = Employee::where('email', $user->email)->first();

        if (!$employee) {
            return [
                'is_employee_view' => true,
                'employee' => null,
            ];
        }

        $today = now()->toDateString();
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        // Monthly stats
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();
        
        $monthlyAttendance = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->get();

        $presentDays = $monthlyAttendance->count();
        // Assuming we count absent days differently or just show present days for now
        
        $lastSalary = Salary::where('employee_id', $employee->id)->latest()->first();

        return [
            'is_employee_view' => true,
            'employee' => $employee,
            'today_attendance' => $todayAttendance,
            'present_days' => $presentDays,
            'total_working_days' => now()->day, // Approximation
            'last_salary' => $lastSalary,
            'company' => $employee->designation?->department?->company, // Context for header
        ];
    }

    public function render()
    {
        return view('livewire.admin.dashboard', [
            'stats' => $this->getStats(),
        ]);
    }
}
