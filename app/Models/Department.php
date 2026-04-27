<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    // Mass assignable attributes
    protected $fillable = [
        'name',
        'description',
        'manager_id',
        'company_id',
    ];

    public function manager() : BelongsTo
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }
        // get the company of the department
    public function company() : BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
    // get the designations of the department
    public function designations():HasMany
    {
        return $this->hasMany(Designation::class);
    }

    // get the employees of the department through designations
    public function employees():mixed
    {
        return $this->throughDesignation()->hasEmployees();
    }

    // get the shifts of the department
    public function shifts():HasMany
    {
        return $this->hasMany(Shift::class);
    }

    // scope to filter departments by company
    public function scopeInCompany($query) :mixed
    {
        return $query->where('company_id', session('company_id'));
    }
}
