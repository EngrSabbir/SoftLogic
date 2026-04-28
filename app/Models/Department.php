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
        'company_id',
    ];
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

    // scope to filter departments by company
    public function scopeInCompany($query) :mixed
    {
        return $query->where('company_id', session('company_id'));
    }
}
