<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class ShiftTemplate extends Model
{
    protected $fillable = [
        'company_id',
        'department_id',
        'created_by',
        'name',
        'start_time',
        'end_time',
        'shift_type',
        'pattern_type',
        'active_days',
        'is_active',
        'description',
    ];

    protected $casts = [
        'active_days' => 'json',
        'is_active' => 'boolean',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    /**
     * Get the company that owns the template
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the department that owns the template
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the user who created the template
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get shifts created from this template
     */
    public function shifts(): HasMany
    {
        return $this->hasMany(ShiftAssignment::class, 'shift_template_id')
            ->with('shift');
    }

    /**
     * Scope: Filter templates by company
     */
    public function scopeInCompany($query)
    {
        return $query->where('company_id', session('company_id'));
    }

    /**
     * Scope: Filter active templates only
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get active days formatted for display
     */
    public function getActiveDays(): array
    {
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $active = [];

        if (is_array($this->active_days)) {
            foreach ($this->active_days as $day => $isActive) {
                if ($isActive) {
                    $active[] = $days[$day];
                }
            }
        }

        return $active;
    }

    /**
     * Check if template is active on specific day of week (0=Monday, 6=Sunday)
     */
    public function isActiveOn($dayOfWeek): bool
    {
        if (!is_array($this->active_days)) {
            $this->active_days = json_decode($this->active_days, true);
        }

        return $this->active_days[$dayOfWeek] ?? false;
    }

    /**
     * Generate shifts from template for date range
     */
    public function generateShifts($startDate, $endDate, $employees = []): array
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $createdShifts = [];

        // Get pattern interval (days)
        $interval = $this->pattern_type === 'bi_weekly' ? 14 : 7;

        while ($start <= $end) {
            // Check if this day should have shifts
            if ($this->isActiveOn($start->dayOfWeek)) {
                // Create shifts for each employee
                foreach ($employees as $employeeId) {
                    // Check for overlap
                    $exists = Shift::where('employee_id', $employeeId)
                        ->where('shift_date', $start->toDateString())
                        ->exists();

                    if (!$exists) {
                        $shift = Shift::create([
                            'company_id' => $this->company_id,
                            'department_id' => $this->department_id,
                            'employee_id' => $employeeId,
                            'created_by' => auth()->id() ?? $this->created_by,
                            'shift_date' => $start->toDateString(),
                            'start_time' => $this->start_time,
                            'end_time' => $this->end_time,
                            'shift_type' => $this->shift_type,
                            'status' => 'draft',
                        ]);

                        // Track assignment
                        ShiftAssignment::create([
                            'shift_template_id' => $this->id,
                            'shift_id' => $shift->id,
                        ]);

                        $createdShifts[] = $shift;
                    }
                }
            }

            $start->addDay();
        }

        return $createdShifts;
    }

    /**
     * Get next 5 shifts that would be generated
     */
    public function getNextGeneratedShifts($count = 5): array
    {
        $shifts = [];
        $date = Carbon::now();
        $dayOfWeek = $date->dayOfWeek;

        while (count($shifts) < $count) {
            if ($this->isActiveOn($date->dayOfWeek)) {
                $shifts[] = [
                    'date' => $date->toDateString(),
                    'day' => $date->format('l'),
                    'time' => $this->start_time . ' - ' . $this->end_time,
                ];
            }
            $date->addDay();
        }

        return $shifts;
    }

    /**
     * Get pattern description for display
     */
    public function getPatternDescription(): string
    {
        $days = implode(', ', $this->getActiveDays());
        $pattern = $this->pattern_type === 'bi_weekly' ? 'Bi-weekly' : 'Weekly';

        return "{$pattern} on {$days}";
    }
}
