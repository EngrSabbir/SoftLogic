<?php

namespace App\Livewire\Admin\Payrolls;

use Livewire\Component;
use App\Models\Payroll;
use App\Models\Employee;

class Edit extends Component
{
    public $payroll_id;
    public $employee_id;
    public $year;
    public $month;

    public $basic_salary = 0;
    public $bonus = 0;
    public $deduction = 0;
    public $net_salary = 0;

    public function mount($id)
    {
        $payroll = Payroll::findOrFail($id);

        $this->payroll_id = $payroll->id;
        $this->employee_id = $payroll->employee_id;
        $this->year = $payroll->year;
        $this->month = $payroll->month;
        $this->basic_salary = $payroll->basic_salary;
        $this->bonus = $payroll->bonus;
        $this->deduction = $payroll->deduction;
        $this->net_salary = $payroll->net_salary;
    }

    // Auto calculate net salary
    public function updated($field)
    {
        if (in_array($field, ['basic_salary', 'bonus', 'deduction'])) {
            $this->calculateNetSalary();
        }
    }

    public function calculateNetSalary()
    {
        $this->net_salary =
            ((float)($this->basic_salary ?? 0)) +
            ((float)($this->bonus ?? 0)) -
            ((float)($this->deduction ?? 0));
    }

    public function update()
    {
        $this->validate([
            'employee_id' => 'required|exists:employees,id',
            'year' => 'required',
            'month' => 'required',
            'basic_salary' => 'required|numeric',
            'bonus' => 'nullable|numeric',
            'deduction' => 'nullable|numeric',
        ]);

        $payroll = Payroll::findOrFail($this->payroll_id);

        $payroll->update([
            'employee_id' => $this->employee_id,
            'year' => $this->year,
            'month' => $this->month,
            'basic_salary' => $this->basic_salary,
            'bonus' => $this->bonus,
            'deduction' => $this->deduction,
            'net_salary' => $this->net_salary,
        ]);

        session()->flash('success', 'Payroll updated successfully!');

        return redirect()->route('payrolls.index');
    }

    public function render()
    {
        return view('livewire.admin.payrolls.edit', [
            'employees' => Employee::inCompany()->get()
        ]);
    }
}
