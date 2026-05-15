<?php

namespace App\Livewire\Admin\Payrolls;

use Livewire\Component;
use App\Models\Payroll;
use App\Models\Employee;

class Edit extends Component
{
    public $payroll;
    public $employee_id;
    public $year;
    public $month;
    public $basic_salary = 0;
    public $bonus = 0;
    public $deduction = 0;
    public $net_salary = 0;

    public function mount($id)
    {
        $this->payroll = Payroll::findOrFail($id);
        $this->employee_id = $this->payroll->employee_id;
        $this->year = $this->payroll->year;
        $this->month = $this->payroll->month;
        $this->basic_salary = $this->payroll->basic_salary;
        $this->bonus = $this->payroll->bonus ?? 0;
        $this->deduction = $this->payroll->deduction ?? 0;
        $this->calculateNetSalary();
    }

    public function updated($field)
    {
        if (in_array($field, ['basic_salary', 'bonus', 'deduction'])) {
            $this->calculateNetSalary();
        }
    }

    public function calculateNetSalary()
    {
        $this->net_salary =
            ($this->basic_salary ?? 0) +
            ($this->bonus ?? 0) -
            ($this->deduction ?? 0);
    }

    public function save()
    {
        $this->validate([
            'employee_id' => 'required|exists:employees,id',
            'year' => 'required',
            'month' => 'required',
            'basic_salary' => 'required|numeric',
            'bonus' => 'nullable|numeric',
            'deduction' => 'nullable|numeric',
        ]);

        $this->payroll->update([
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
            'employees' => Employee::whereHas('department', function($q) {
                $q->where('company_id', session('company_id'));
            })->get()
        ]);
    }
}
