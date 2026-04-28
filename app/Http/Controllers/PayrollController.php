<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollController extends Controller
{
    public function downloadPdf()
    {
        $search = request('search', '');

        $payrolls = Payroll::with('employee')
            ->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            })
            ->latest()
            ->get();

        $pdf = Pdf::loadView('livewire.admin.payrolls.pdf', compact('payrolls'));
        return $pdf->download('payrolls-' . now()->format('Y-m-d') . '.pdf');
    }
}
