<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaveType extends Model
{
    protected $fillable = [
        'name',
        'company_id',
        'allowed_days_per_year',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'allowed_days_per_year' => 'integer',
    ];

    // Get the company that owns this leave type
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    // Get all leave balances for this leave type
    public function leaveBalances(): HasMany
    {
        return $this->hasMany(LeaveBalance::class);
    }

    // Get all leave requests for this leave type
    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    // Scope to filter leave types by company
    public function scopeInCompany($query): mixed
    {
        return $query->where('company_id', session('company_id'));
    }

    // Scope to search by name
    public function scopeSearchByName($query, $name): mixed
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }
}
