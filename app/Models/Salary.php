<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Salary extends Model
{
    protected $fillable = [
        'payroll_id',
        'employee_id',
        'gross_salary',
    ];

    public function payroll() : BelongsTo
    {
        return $this->belongsTo(Payroll::class);
    }
    public function employee() : BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // Scope to filter salaries by company
    public function scopeInCompany($query): mixed
    {
        return $query->whereHas('payroll', function ($q) {
            $q->inCompany();
        });
    }
}
