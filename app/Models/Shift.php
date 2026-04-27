<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    protected $fillable = [
        'name',
        'start_time',
        'end_time',
        'company_id',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Get the company that owns this shift
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    // Get all shift assignments for this shift
    public function shiftAssignments(): HasMany
    {
        return $this->hasMany(ShiftAssignment::class);
    }

    // Scope to filter shifts by company
    public function scopeInCompany($query): mixed
    {
        return $query->where('company_id', session('company_id'));
    }

    // Scope to search shifts by name
    public function scopeSearchByName($query, $name): mixed
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }
}
