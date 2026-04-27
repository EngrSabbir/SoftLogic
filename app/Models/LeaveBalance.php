<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveBalance extends Model
{
    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'total_entitlement',
        'used_days',
        'remaining_days',
        'year',
    ];

    protected $casts = [
        'total_entitlement' => 'decimal:2',
        'used_days' => 'decimal:2',
        'remaining_days' => 'decimal:2',
        'year' => 'integer',
    ];

    // Get the employee for this balance
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // Get the leave type for this balance
    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    // Scope to filter balances by company (through employee)
    public function scopeInCompany($query): mixed
    {
        return $query->whereHas('employee', function ($q) {
            $q->inCompany();
        });
    }

    // Scope to filter by year
    public function scopeByYear($query, $year): mixed
    {
        return $query->where('year', $year);
    }

    // Scope to filter by employee
    public function scopeByEmployee($query, $employee_id): mixed
    {
        return $query->where('employee_id', $employee_id);
    }
}
