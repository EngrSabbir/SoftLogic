<?php

namespace App\Livewire\Admin\Payrolls;

use Livewire\Component;
use App\Models\Payroll;
use App\Models\Salary;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class Show extends Component
{
    public $payroll;

    public function mount($id)
    {
        $this->payroll = Payroll::inCompany()->find($id);
    }
    public function generatePayslip($id)
    {
        $salary = Salary::find($id);
        $pdf = Pdf::loadView('pdf.payslip', ['salary' => $salary]);
        $pdf->setPaper('A4', 'portrait');
        $filpath = storage_path(Str::slug($salary->employee->full_name).'-payslip.pdf');
        $pdf->save($filpath);
        return response()->download($filpath)->deleteFileAfterSend(true);
    }
    public function render()
    {
        return view('livewire.admin.payrolls.show');
    }
}
