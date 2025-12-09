<?php

namespace App\Livewire\Admin;

use App\Models\Contract;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\Company;
use Livewire\Component;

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
            // Placeholder leave data
            'leaves' => [
                'pending' => 3,
                'approved' => 12,
                'rejected' => 1,
            ],
            // Placeholder recruitment data
            'recruitment' => [
                'open_roles' => 4,
                'candidates' => 18,
            ],
        ];
    }

    public function render()
    {
        return view('livewire.admin.dashboard', [
            'stats' => $this->getStats(),
        ]);
    }
}
