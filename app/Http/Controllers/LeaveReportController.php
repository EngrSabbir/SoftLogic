<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LeaveReportController extends Controller
{
    public function exportCsv(Request $request)
    {
        $user = $request->user();
        $query = LeaveRequest::with(['employee']);

        if ($user && $user->isEmployee()) {
            $query->whereHas('employee', function ($q) use ($user) {
                $q->where('email', $user->email);
            });
        } elseif (! $user->isSuperAdmin()) {
            $companyId = session('company_id');
            $query->whereHas('employee.designation.department', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            });
        }

        $leaveRequests = $query->orderByDesc('created_at')->get();
        $filename = 'leave-report-' . now()->format('Ymd-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($leaveRequests) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Employee', 'Email', 'Type', 'Start Date', 'End Date', 'Days', 'Status', 'Requested At', 'Approved By', 'Approver Comment']);

            foreach ($leaveRequests as $leave) {
                fputcsv($handle, [
                    $leave->id,
                    $leave->employee->name ?? 'N/A',
                    $leave->employee->email ?? 'N/A',
                    ucfirst($leave->type),
                    $leave->start_date,
                    $leave->end_date,
                    $leave->requested_days,
                    ucfirst($leave->status),
                    $leave->created_at->format('Y-m-d H:i:s'),
                    $leave->approver?->name ?? 'N/A',
                    $leave->admin_comment ?? '',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $user = $request->user();
        $query = LeaveRequest::with(['employee']);

        if ($user && $user->isEmployee()) {
            $query->whereHas('employee', function ($q) use ($user) {
                $q->where('email', $user->email);
            });
        } elseif (! $user->isSuperAdmin()) {
            $companyId = session('company_id');
            $query->whereHas('employee.designation.department', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            });
        }

        $leaveRequests = $query->orderByDesc('created_at')->get();
        $pdf = Pdf::loadView('pdf.leave-report', ['leaveRequests' => $leaveRequests, 'user' => $user]);
        $filename = Str::slug('leave-report-' . now()->format('Y-m-d H-i-s')) . '.pdf';

        return $pdf->download($filename);
    }
}
