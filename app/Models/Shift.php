<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    protected $fillable = [
        'company_id',
        'department_id',
        'employee_id',
        'created_by',
        'shift_date',
        'start_time',
        'end_time',
        'shift_type',
        'status',
        'notes',
    ];

    protected $casts = [
        'shift_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    /**
     * Get the company that owns the shift
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the department that owns the shift
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the employee assigned to the shift
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who created the shift
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get shift swaps initiated from this shift
     */
    public function swapsFrom(): HasMany
    {
        return $this->hasMany(ShiftSwap::class, 'from_shift_id');
    }

    /**
     * Get shift swaps to this shift
     */
    public function swapsTo(): HasMany
    {
        return $this->hasMany(ShiftSwap::class, 'to_shift_id');
    }

    /**
     * Get shift assignments (template tracking)
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(ShiftAssignment::class);
    }

    /**
     * Scope: Filter shifts by company
     */
    public function scopeInCompany($query)
    {
        return $query->where('company_id', session('company_id'));
    }

    /**
     * Scope: Filter shifts by specific date
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('shift_date', $date);
    }

    /**
     * Scope: Filter shifts by employee
     */
    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * Scope: Filter shifts by department
     */
    public function scopeForDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    /**
     * Scope: Filter shifts by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Filter future shifts
     */
    public function scopeFuture($query)
    {
        return $query->where('shift_date', '>=', now()->toDateString());
    }

    /**
     * Scope: Filter past shifts
     */
    public function scopePast($query)
    {
        return $query->where('shift_date', '<', now()->toDateString());
    }

    /**
     * Check if shift overlaps with another shift
     */
    public function isOverlapWith($employeeId, $shiftDate, $startTime, $endTime, $excludeShiftId = null): bool
    {
        $query = Shift::where('employee_id', $employeeId)
            ->where('company_id', session('company_id'))
            ->where('shift_date', $shiftDate)
            ->where(function ($q) use ($startTime, $endTime) {
                // Shifts overlap if: new_start < existing_end AND new_end > existing_start
                $q->where(function ($subQ) use ($startTime, $endTime) {
                    $subQ->where('start_time', '<', $endTime)
                        ->where('end_time', '>', $startTime);
                });
            });

        if ($excludeShiftId) {
            $query->where('id', '!=', $excludeShiftId);
        }

        return $query->exists();
    }

    /**
     * Get duration of shift in hours
     */
    public function getDurationInHours(): float
    {
        $start = \Carbon\Carbon::createFromFormat('H:i', $this->start_time);
        $end = \Carbon\Carbon::createFromFormat('H:i', $this->end_time);
        return $start->diffInMinutes($end) / 60;
    }

    /**
     * Lock past shifts (status = locked)
     */
    public static function lockPastShifts()
    {
        return self::where('company_id', session('company_id'))
            ->where('shift_date', '<', now()->toDateString())
            ->where('status', '!=', 'locked')
            ->update(['status' => 'locked']);
    }

    /**
     * Get formatted shift time
     */
    public function getFormattedTimeAttribute(): string
    {
        return $this->start_time . ' - ' . $this->end_time;
    }

    /**
     * Check if shift is in the past
     */
    public function isPast(): bool
    {
        return $this->shift_date < now()->toDateString();
    }

    /**
     * Check if shift can be edited
     */
    public function canBeEdited(): bool
    {
        return $this->status !== 'locked' && !$this->isPast();
    }
}
