<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShiftAssignment extends Model
{
    protected $fillable = [
        'employee_id',
        'shift_id',
        'assigned_date',
        'rotation_type',
        'is_active',
    ];

    protected $casts = [
        'assigned_date' => 'date',
        'is_active' => 'boolean',
    ];

    // Get the employee for this assignment
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // Get the shift for this assignment
    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    // Scope to filter assignments by company (through employee)
    public function scopeInCompany($query): mixed
    {
        return $query->whereHas('employee', function ($q) {
            $q->inCompany();
        });
    }

    // Scope to filter by employee
    public function scopeByEmployee($query, $employee_id): mixed
    {
        return $query->where('employee_id', $employee_id);
    }

    // Scope to filter by date
    public function scopeByDate($query, $date): mixed
    {
        return $query->where('assigned_date', $date);
    }
}
