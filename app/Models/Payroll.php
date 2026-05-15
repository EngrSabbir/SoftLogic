<?php

namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payroll extends Model
{
    protected $fillable = [
        'company_id',
        'employee_id',
        'salary',
        'bonus',
        'deduction',
        'net_salary',
        'month',
        'year',
        'status',
    ];

    // Employee Relation
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    public function company() : BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
    public function salaries() : HasMany
    {
        return $this->hasMany(Salary::class);
    }
    public function payments() : HasMany
    {
        return $this->hasMany(Payment::class);
    }
    public function scopeInCompany($query) : mixed
    {
        return $query->where('company_id', $this->company_id);
    }
    public function getMonthYearAttribute() : string
    {
        return $this->year . ' ' . $this->month;
    }
   public function getMonthStingAttribute() : string
   {
       return Carbon::parse($this->month_year)->format('F Y');
   }
}
