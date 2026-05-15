<?php

namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Payroll extends Model
{
    protected $fillable = [
        'company_id',
        'employee_id',
        'year',
        'month',
        'basic_salary',
        'bonus',
        'deduction',
        'net_salary',
    ];

    public function company() : BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
    public function employee() : BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
    public function salaries() : HasMany
    {
        return $this->hasMany(Salary::class);
    }
    public function payments() : HasMany
    {
        return $this->hasMany(Payment::class);
    }
    public function employees() : HasManyThrough
    {
        return $this->hasManyThrough(Employee::class, Salary::class);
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
