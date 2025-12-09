<?php

namespace App\Livewire\Admin\Payrolls;

use App\Models\Employee;
use App\Models\Payroll;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Session;


class Index extends Component
{
    use WithPagination, WithoutUrlPagination;
    public $monthYear;

    public function rules()
    {
        return [
            'monthYear' => 'required',
        ];
    }
    public function payrollGenerate(): void
    {
        $this->validate();
        $date = Carbon::parse($this->monthYear);
        if (Payroll::inCompany()->where('month', $date->format('m'))->where('year', $date->format('Y'))->exists()) {
            $this->addError('monthYear', 'Payroll for the selected month and year already exists.');
            return;
        } else {
            $payroll = new Payroll();
            $payroll->month = $date->format('m');
            $payroll->year = $date->format('Y');
            $payroll->company_id = 'company_id';
            $payroll->save();
            foreach (Employee::inCompany()->get() as $employee) {
                $conttract = $employee->getActiveContract($date->startOfMonth(), $date->endOfMonth()->toDateString());
                if ($conttract) {
                    $payroll->salaries()->create([
                        'employee_id' => $employee->id,
                        'gross_salary' => $conttract->getTotalEarnings(date('Y-m')),
                    ]);
                }
            }
            Session::flash('success', 'Payroll generated successfully.');
        }
    }
    public function updatepayrolls($id): void
    {
        $payroll = Payroll::inCompany()->find($id);
        $payroll->salaries()->delete();
        foreach (Employee::inCompany()->get() as $employee) {
            $contract = $employee->getActiveContract(start_date:$payroll->year.'-'.$payroll->month.'-01', end_date:Carbon::parse($payroll->year.'-'.$payroll->month.'-01')->endOfMonth()->toDateString());
            if ($contract) {
                $payroll->salaries()->create([
                    'employee_id' => $employee->id,
                    'gross_salary' => $contract->getTotalEarnings(date(format: 'Y-m')),
                ]);
            }
            Session::flash('success', 'Payroll updated successfully.');
        }
    }
    public function render()
    {
        return view('livewire.admin.payrolls.index', [
            'payrolls' => Payroll::inCompany()
                ->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->paginate(10),
        ]);
    }
}
