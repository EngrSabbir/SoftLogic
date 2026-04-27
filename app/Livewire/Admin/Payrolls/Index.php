<?php

namespace App\Livewire\Admin\Payrolls;

use App\Models\Employee;
use App\Models\Payroll;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Session;
use App\Models\Salary;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;
    public $monthYear;

    public function rules()
    {
        return [
            'monthYear' => 'required|date_format:Y-m',
        ];
    }

    public function payrollGenerate(): void
    {
        $this->validate();
        $date = Carbon::parse($this->monthYear . '-01');

        if (Payroll::inCompany()->where('month', $date->format('m'))->where('year', $date->format('Y'))->exists()) {
            $this->addError('monthYear', 'Payroll for the selected month and year already exists.');
            return;
        }

        $payroll = new Payroll();
        $payroll->month = $date->format('m');
        $payroll->year = $date->format('Y');
        $payroll->company_id = session('company_id');
        $payroll->save();

        foreach (Employee::inCompany()->get() as $employee) {
            $contract = $employee->getActiveContract($date->startOfMonth(), $date->endOfMonth()->toDateString());
            if ($contract) {
                $payroll->salaries()->create([
                    'employee_id' => $employee->id,
                    'gross_salary' => $contract->getTotalEarnings($date->format('Y-m')),
                ]);
            }
        }

        Session::flash('success', 'Payroll generated successfully.');
        $this->reset('monthYear');
    }

    public function updatePayrolls($id): void
    {
        $payroll = Payroll::inCompany()->findOrFail($id);

        $payroll->salaries()->delete();

        $startDate = Carbon::createFromDate($payroll->year, $payroll->month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        foreach (Employee::inCompany()->get() as $employee) {
            $contract = $employee->getActiveContract($startDate, $endDate);
            if ($contract) {
                $payroll->salaries()->create([
                    'employee_id' => $employee->id,
                    'gross_salary' => $contract->getTotalEarnings($payroll->year . '-' . $payroll->month),
                ]);
            }
        }

        Session::flash('success', 'Payroll updated successfully.');
    }

    public function render()
    {
        $user = Auth::user();

        // Employees can only view their own salary records
        if ($user->isEmployee()) {
            $employee = Employee::where('email', $user->email)->first();
            $salaries = $employee
                ? Salary::where('employee_id', $employee->id)
                    ->with('payroll')
                    ->latest()
                    ->paginate(10)
                : collect();

            return view('livewire.admin.payrolls.index', [
                'salaries' => $salaries,
                'is_employee' => true,
            ]);
        }

        // Only admin, hr_admin, and account_admin can manage payrolls
        if (!($user->isSuperAdmin() || $user->isAdmin() || $user->isHrAdmin() || $user->isAccountAdmin())) {
            abort(403, 'Unauthorized access to payroll management.');
        }

        return view('livewire.admin.payrolls.index', [
            'payrolls' => Payroll::inCompany()
                ->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->paginate(10),
            'is_employee' => false,
        ]);
    }
}
