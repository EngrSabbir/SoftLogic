<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'reason',
        'days_requested',
        'status',
        'approved_by',
        'approval_date',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approval_date' => 'date',
        'days_requested' => 'decimal:2',
    ];

    // Get the employee who requested the leave
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // Get the leave type
    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    // Get the user who approved the request
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scope to filter by company (through employee)
    public function scopeInCompany($query): mixed
    {
        return $query->whereHas('employee', function ($q) {
            $q->inCompany();
        });
    }

    // Scope to filter by status
    public function scopeByStatus($query, $status): mixed
    {
        return $query->where('status', $status);
    }

    // Scope to get pending requests
    public function scopePending($query): mixed
    {
        return $query->where('status', 'pending');
    }

    // Scope to get approved requests
    public function scopeApproved($query): mixed
    {
        return $query->where('status', 'approved');
    }

    // Scope to get rejected requests
    public function scopeRejected($query): mixed
    {
        return $query->where('status', 'rejected');
    }

    // Scope to filter by employee
    public function scopeByEmployee($query, $employee_id): mixed
    {
        return $query->where('employee_id', $employee_id);
    }
}
