<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Company;

class AttendanceController extends Controller
{
    // List attendances: super admins see all, admins/hr see company, employees see own
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isSuperAdmin()) {
            $attendances = Attendance::with(['employee.designation.department.company'])->latest()->paginate(25);
        } elseif ($user->isEmployee()) {
            $employee = Employee::where('email', $user->email)->first();
            $attendances = $employee ? Attendance::where('employee_id', $employee->id)->with(['employee.designation.department.company'])->latest()->paginate(25) : collect();
        } else {
            // admin/hr/account: scope to their companies
            $companyId = session('company_id');
            $attendances = Attendance::where('company_id', $companyId)->with(['employee.designation.department.company'])->latest()->paginate(25);
        }

        if ($request->wantsJson()) {
            return response()->json($attendances);
        }

        return view('attendance.index', ['attendances' => $attendances]);
    }

    // Employee or authorized admin/HR can check in
    public function checkIn(Request $request)
    {
        $user = $request->user();

        $employeeId = $request->input('employee_id');

        if ($user->isEmployee()) {
            $employee = Employee::where('email', $user->email)->first();
            if (!$employee && $employeeId) {
                $employee = Employee::find($employeeId);
            }
            
            if (!$employee) {
                return redirect()->back()->with('error', 'Employee profile not found for this user.');
            }
        } else {
            $employee = Employee::find($employeeId);
            if (!$employee) {
                return redirect()->back()->with('error', 'Employee not found.');
            }
            if (! $user->isSuperAdmin() && ! $user->belongsToCompanyId($employee->designation?->department?->company_id)) {
                abort(403);
            }
        }

        $companyId = $employee->designation?->department?->company_id ?? session('company_id');

        if (!$companyId) {
            $companyId = $user->companies()->first()?->id;
        }

        if (!$companyId) {
            return redirect()->back()->with('error', 'Unable to determine company context. Please contact HR.');
        }

        $today = now(config('datetime.timezone'))->toDateString();
        $attendance = Attendance::where('employee_id', $employee->id)->where('date', $today)->first();
        if ($attendance && $attendance->check_in_at) {
            return redirect()->back()->with('error', 'Already checked in today.');
        }

        if (! $attendance) {
            $attendance = Attendance::create([
                'employee_id' => $employee->id,
                'company_id' => $companyId,
                'date' => $today,
                'check_in_at' => now(config('datetime.timezone')),
            ]);
        } else {
            $attendance->check_in_at = now(config('datetime.timezone'));
            $attendance->save();
        }

        return redirect()->back()->with('success', 'Checked in successfully.');
    }

    // Employee or authorized admin/HR can check out
    public function checkOut(Request $request)
    {
        $user = $request->user();

        $employeeId = $request->input('employee_id');

        if ($user->isEmployee()) {
            $employee = Employee::where('email', $user->email)->first();
            if (!$employee && $employeeId) {
                $employee = Employee::find($employeeId);
            }

            if (!$employee) {
                return redirect()->back()->with('error', 'Employee profile not found for this user.');
            }
        } else {
            $employee = Employee::find($employeeId);
            if (!$employee) {
                return redirect()->back()->with('error', 'Employee not found.');
            }
            if (! $user->isSuperAdmin() && ! $user->belongsToCompanyId($employee->designation?->department?->company_id)) {
                abort(403);
            }
        }

        $today = now()->toDateString();
        $attendance = Attendance::where('employee_id', $employee->id)->where('date', $today)->first();
        if (! $attendance || ! $attendance->check_in_at) {
            return redirect()->back()->with('error', 'No check-in record found for today.');
        }

        if ($attendance->check_out_at) {
            return redirect()->back()->with('error', 'Already checked out today.');
        }

        $attendance->check_out_at = now(config('datetime.timezone'));
        $attendance->save();

        return redirect()->back()->with('success', 'Checked out successfully.');
    }
}
