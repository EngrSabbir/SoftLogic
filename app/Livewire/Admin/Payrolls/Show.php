<?php

namespace App\Livewire\Admin\Payrolls;

use Livewire\Component;
use App\Models\Payroll;
use App\Models\Salary;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class Show extends Component
{
    public $payroll;

    public function mount($id)
    {
        $payroll = Payroll::findOrFail($id);

        // Check if user belongs to this payroll's company
        if (!Auth::user()->belongsToCompanyId($payroll->company_id)) {
            abort(403, 'Unauthorized access to this payroll.');
        }

        $this->payroll = $payroll;
    }

    public function generatePayslip($id)
    {
        $salary = Salary::findOrFail($id);

        // Verify salary belongs to this payroll
        if ($salary->payroll_id !== $this->payroll->id) {
            abort(403, 'Unauthorized access to this salary.');
        }

        // Get employee name - support both full_name and name attributes
        $employeeName = $salary->employee->full_name ?? $salary->employee->name;

        $pdf = Pdf::loadView('pdf.payslip', ['salary' => $salary]);
        $pdf->setPaper('A4', 'portrait');
        $filpath = storage_path(Str::slug($employeeName) . '-payslip-' . $salary->id . '.pdf');
        $pdf->save($filpath);
        return response()->download($filpath)->deleteFileAfterSend(true);
    }

    public function render()
    {
        return view('livewire.admin.payrolls.show', [
            'salaries' => $this->payroll->salaries()->with('employee')->get(),
        ]);
    }
}

