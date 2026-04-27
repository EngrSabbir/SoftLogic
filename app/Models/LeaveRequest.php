<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaveRequest extends Model
{
    protected $fillable = [
        'employee_id',
        'leave_policy_id',
        'manager_id',
        'type',
        'start_date',
        'end_date',
        'reason',
        'requested_days',
        'manager_comment',
        'admin_comment',
        'status',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function policy(): BelongsTo
    {
        return $this->belongsTo(LeavePolicy::class, 'leave_policy_id');
    }

    public function history(): HasMany
    {
        return $this->hasMany(LeaveRequestHistory::class);
    }

    // Scope to filter leave requests by company
    public function scopeInCompany($query): mixed
    {
        return $query->whereHas('employee', function ($q) {
            $q->inCompany();
        });
    }
}
