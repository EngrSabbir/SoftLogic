<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveBalance extends Model
{
    protected $fillable = [
        'employee_id',
        'leave_policy_id',
        'year',
        'total_days',
        'used_days',
    ];

    protected $casts = [
        'total_days' => 'integer',
        'used_days' => 'integer',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function policy(): BelongsTo
    {
        return $this->belongsTo(LeavePolicy::class, 'leave_policy_id');
    }

    public function getRemainingDaysAttribute(): int
    {
        return max(0, $this->total_days - $this->used_days);
    }

    // Scope to filter leave balances by company
    public function scopeInCompany($query): mixed
    {
        return $query->whereHas('employee', function ($q) {
            $q->inCompany();
        });
    }
}
