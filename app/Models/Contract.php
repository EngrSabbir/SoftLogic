<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contract extends Model
{
    // Mass assignable attributes
    protected $fillable = [
        'employee_id',
        'designation_id',
        'start_date',
        'end_date',
        'rate_type',
        'rate',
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
    public function getTotalEarnings($monthYear) : mixed
    {
        if ($this->rate_type === 'monthly') {
            return $this->rate;
        }

        // Daily rate logic
        $date = \Carbon\Carbon::parse($monthYear);
        $start = $date->copy()->startOfMonth();
        $end = $date->copy()->endOfMonth();

        // Contract duration constraints
        $contractStart = \Carbon\Carbon::parse($this->start_date);
        $contractEnd = $this->end_date ? \Carbon\Carbon::parse($this->end_date) : $end;

        $effectiveStart = $start->max($contractStart);
        $effectiveEnd = $end->min($contractEnd);
        
        if ($effectiveStart > $effectiveEnd) {
            return 0;
        }

        $daysWorked = \App\Models\Attendance::where('employee_id', $this->employee_id)
            ->whereBetween('date', [$effectiveStart, $effectiveEnd])
            ->whereNotNull('check_in_at')
            ->count();

        return $daysWorked * $this->rate;
    }
}
