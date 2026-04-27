<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShiftSwap extends Model
{
    protected $fillable = [
        'company_id',
        'from_shift_id',
        'to_shift_id',
        'requester_id',
        'approver_id',
        'status',
        'reason',
        'comment',
        'requested_at',
        'approved_at',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the company
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the shift being requested to swap from
     */
    public function fromShift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'from_shift_id');
    }

    /**
     * Get the shift being requested to swap to
     */
    public function toShift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'to_shift_id');
    }

    /**
     * Get the employee requesting the swap
     */
    public function requester(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'requester_id');
    }

    /**
     * Get the user who approved/rejected the swap
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    /**
     * Scope: Filter pending swaps
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: Filter by company
     */
    public function scopeInCompany($query)
    {
        return $query->where('company_id', session('company_id'));
    }

    /**
     * Scope: Filter by approval status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Approve the swap and execute it
     */
    public function approve($comment = null): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }

        // Validate shifts still exist and are not locked
        if ($this->fromShift->status === 'locked' || $this->toShift->status === 'locked') {
            return false;
        }

        // Swap the employees
        $fromEmployee = $this->fromShift->employee_id;
        $toEmployee = $this->toShift->employee_id;

        $this->fromShift->update(['employee_id' => $toEmployee]);
        $this->toShift->update(['employee_id' => $fromEmployee]);

        // Update swap status
        $this->update([
            'status' => 'approved',
            'approver_id' => auth()->id(),
            'comment' => $comment,
            'approved_at' => now(),
        ]);

        return true;
    }

    /**
     * Reject the swap
     */
    public function reject($comment = null): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }

        $this->update([
            'status' => 'rejected',
            'approver_id' => auth()->id(),
            'comment' => $comment,
            'approved_at' => now(),
        ]);

        return true;
    }

    /**
     * Check if swap can be approved
     */
    public function canBeApproved(): bool
    {
        return $this->status === 'pending'
            && $this->fromShift()->exists()
            && $this->toShift()->exists()
            && $this->fromShift->status !== 'locked'
            && $this->toShift->status !== 'locked';
    }
}
