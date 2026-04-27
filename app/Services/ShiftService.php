<?php

namespace App\Services;

use App\Models\Shift;
use App\Models\ShiftTemplate;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Carbon\Carbon;

class ShiftService
{
    /**
     * Check if creating a shift would cause overlap
     */
    public function checkOverlap($employeeId, $shiftDate, $startTime, $endTime, $excludeShiftId = null): bool
    {
        $query = Shift::where('employee_id', $employeeId)
            ->where('shift_date', $shiftDate);

        // Check for time overlap
        $query->where(function ($q) use ($startTime, $endTime) {
            $q->where('start_time', '<', $endTime)
                ->where('end_time', '>', $startTime);
        });

        if ($excludeShiftId) {
            $query->where('id', '!=', $excludeShiftId);
        }

        return $query->exists();
    }

    /**
     * Check if employee is on leave during shift
     */
    public function isEmployeeOnLeave($employeeId, $shiftDate): bool
    {
        return LeaveRequest::where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->where('start_date', '<=', $shiftDate)
            ->where('end_date', '>=', $shiftDate)
            ->exists();
    }

    /**
     * Check if employee has active contract
     */
    public function hasActiveContract($employeeId, $shiftDate): bool
    {
        return Employee::where('id', $employeeId)
            ->whereHas('contracts', function ($q) use ($shiftDate) {
                $q->where('start_date', '<=', $shiftDate)
                    ->where('end_date', '>=', $shiftDate);
            })
            ->exists();
    }

    /**
     * Validate shift creation/update
     */
    public function validateShift($employeeId, $shiftDate, $startTime, $endTime, $excludeShiftId = null): array
    {
        $errors = [];

        // Time validation
        if ($startTime >= $endTime) {
            $errors[] = 'Start time must be before end time';
        }

        // Duration check (minimum 2 hours)
        $start = Carbon::createFromFormat('H:i', $startTime);
        $end = Carbon::createFromFormat('H:i', $endTime);
        if ($start->diffInHours($end) < 2) {
            $errors[] = 'Shift must be at least 2 hours long';
        }

        // Overlap check
        if ($this->checkOverlap($employeeId, $shiftDate, $startTime, $endTime, $excludeShiftId)) {
            $errors[] = 'Employee already has a shift during this time on this date';
        }

        // Leave check
        if ($this->isEmployeeOnLeave($employeeId, $shiftDate)) {
            $errors[] = 'Employee is on approved leave during this date';
        }

        // Contract check
        if (!$this->hasActiveContract($employeeId, $shiftDate)) {
            $errors[] = 'Employee does not have an active contract for this date';
        }

        return $errors;
    }

    /**
     * Create bulk shifts for multiple employees
     */
    public function bulkCreateShifts($companyId, $departmentId, $shiftDate, $startTime, $endTime, $employeeIds, $shiftType = 'custom'): array
    {
        $created = [];
        $failed = [];

        foreach ($employeeIds as $employeeId) {
            $errors = $this->validateShift($employeeId, $shiftDate, $startTime, $endTime);

            if (!empty($errors)) {
                $employee = Employee::find($employeeId);
                $failed[] = [
                    'employee_id' => $employeeId,
                    'employee_name' => $employee?->name,
                    'errors' => $errors,
                ];
                continue;
            }

            $shift = Shift::create([
                'company_id' => $companyId,
                'department_id' => $departmentId,
                'employee_id' => $employeeId,
                'created_by' => auth()->id(),
                'shift_date' => $shiftDate,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'shift_type' => $shiftType,
                'status' => 'draft',
            ]);

            $created[] = $shift;
        }

        return [
            'created' => $created,
            'failed' => $failed,
        ];
    }

    /**
     * Generate shifts from template
     */
    public function generateFromTemplate($templateId, $startDate, $endDate, $employeeIds = []): array
    {
        $template = ShiftTemplate::findOrFail($templateId);

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        // If no employees specified, get all from department
        if (empty($employeeIds)) {
            $employeeIds = Employee::whereHas('designation', function ($q) use ($template) {
                $q->where('department_id', $template->department_id);
            })
            ->pluck('id')
            ->toArray();
        }

        return $template->generateShifts($start->toDateString(), $end->toDateString(), $employeeIds);
    }

    /**
     * Lock all past shifts
     */
    public function lockPastShifts(): int
    {
        return Shift::where('shift_date', '<', now()->toDateString())
            ->where('status', '!=', 'locked')
            ->update(['status' => 'locked']);
    }

    /**
     * Get shift statistics for dashboard
     */
    public function getShiftStats($companyId, $dateRange = 'month'): array
    {
        $startDate = match ($dateRange) {
            'week' => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            'quarter' => now()->startOfQuarter(),
            default => now()->startOfMonth(),
        };

        $endDate = match ($dateRange) {
            'week' => now()->endOfWeek(),
            'month' => now()->endOfMonth(),
            'quarter' => now()->endOfQuarter(),
            default => now()->endOfMonth(),
        };

        $shifts = Shift::where('company_id', $companyId)
            ->where('shift_date', '>=', $startDate)
            ->where('shift_date', '<=', $endDate)
            ->get();

        return [
            'total_shifts' => $shifts->count(),
            'draft_shifts' => $shifts->where('status', 'draft')->count(),
            'published_shifts' => $shifts->where('status', 'published')->count(),
            'locked_shifts' => $shifts->where('status', 'locked')->count(),
            'employees_scheduled' => $shifts->pluck('employee_id')->unique()->count(),
            'avg_shifts_per_employee' => $shifts->count() > 0 ? $shifts->pluck('employee_id')->unique()->count() : 0,
        ];
    }

    /**
     * Calculate unscheduled employees for a department
     */
    public function getUnscheduledEmployees($departmentId, $shiftDate): array
    {
        $scheduled = Shift::where('department_id', $departmentId)
            ->where('shift_date', $shiftDate)
            ->pluck('employee_id')
            ->toArray();

        return Employee::whereHas('designation', function ($q) use ($departmentId) {
            $q->where('department_id', $departmentId);
        })
        ->whereNotIn('id', $scheduled)
        ->get()
        ->toArray();
    }
}
