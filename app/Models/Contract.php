<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contract extends Model
{
    // Mass assignable attributes
    protected $fillable = [
        'employee_id',
        'start_date',
        'end_date',
        'details',
    ];
    public function employee() : BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
    public function designation() : BelongsTo
    {
        return $this->BelongsTo(Designation::class);
    }
    public function scopeInCompany($query) : mixed
    {
        return $query->whereHas('employee', function ($q) {
            $q->inCompany();
        });
    }
    public function getDurationAttribute() : string
    {
        $start = \Carbon\Carbon::parse($this->start_date);
        $end = \Carbon\Carbon::parse($this->end_date);
        return $start->diffInDays($end) . ' days';
    }
    public function scopeSearchByEmployee($query, $name) : mixed
    {
        return $query->whereHas('employee', function ($q) use ($name) {
            $q->where('name', 'like', "%$name%");
        });
    }
    public function gteTotalEarnings($monthYear) : mixed
    {
        return $this->rate_type === 'monthly'
            ? $this->rate * \Carbon\Carbon::parse($monthYear)->daysInMonth
            : 0;
    }
}
