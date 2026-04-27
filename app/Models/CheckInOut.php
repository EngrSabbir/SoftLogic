<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CheckInOut extends Model
{
    protected $fillable = [
        'employee_id',
        'check_in_time',
        'check_out_time',
        'work_date',
        'hours_worked',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'check_in_time' => 'datetime',
            'check_out_time' => 'datetime',
            'work_date' => 'date',
            'hours_worked' => 'decimal:2',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function calculateHours(): void
    {
        if ($this->check_in_time && $this->check_out_time) {
            $this->hours_worked = $this->check_out_time->diffInHours($this->check_in_time, false);
            $this->status = 'checked_out';
            $this->save();
        }
    }

    public function scopeToday($query)
    {
        return $query->whereDate('work_date', now());
    }

    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('work_date', [$startDate, $endDate]);
    }
}

