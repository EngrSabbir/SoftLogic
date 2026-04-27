<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'payroll_id',
        'employee_id',
        'amount',
        'payment_date',
        'payment_method',
        'transaction_reference',
    ];

    public function payroll(): BelongsTo
    {
        return $this->belongsTo(Payroll::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // Scope to filter payments by company
    public function scopeInCompany($query): mixed
    {
        return $query->whereHas('payroll', function ($q) {
            $q->inCompany();
        });
    }
}
