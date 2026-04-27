<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Designation extends Model
{
    // Mass assignable attributes
    protected $fillable = [
        'department_id',
        'name',
        'description',
    ];

    // get the department of the designation
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
    // get the employees of the designation
    public function employees():HasMany
    {
        return $this->hasMany(Employee::class);
    }
    // scope to filter designations by company
    public function scopeInCompany($query) :mixed
    {
        return $query->whereHas('department', function ($q) {
            $q->inCompany();
        });
    }
}
