<?php

namespace App\Livewire\Admin\Shifts\Templates;

use App\Models\ShiftTemplate;
use App\Models\Department;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    #[Validate('required|integer|exists:departments,id')]
    public $department_id = '';

    #[Validate('required|string|max:255')]
    public $name = '';

    #[Validate('required|date_format:H:i|before:end_time')]
    public $start_time = '';

    #[Validate('required|date_format:H:i|after:start_time')]
    public $end_time = '';

    #[Validate('in:morning,evening,night,custom')]
    public $shift_type = 'custom';

    #[Validate('in:daily,weekly,bi_weekly')]
    public $pattern_type = 'daily';

    public $active_days = [];

    #[Validate('nullable|string|in:fixed,rotating')]
    public $duration_type = 'fixed';

    #[Validate('nullable|integer|min:1|max:365')]
    public $rotation_days = null;

    #[Validate('nullable|integer|min:1|max:365')]
    public $days_duration = 365;

    #[Validate('nullable|date|after:today')]
    public $end_date = null;

    #[Validate('nullable|string')]
    public $description = '';

    public function mount(): void
    {
        // Initialize active_days with default (Mon-Fri)
        $this->active_days = [
            '0' => true,  // Monday
            '1' => true,  // Tuesday
            '2' => true,  // Wednesday
            '3' => true,  // Thursday
            '4' => true,  // Friday
            '5' => false, // Saturday
            '6' => false, // Sunday
        ];
    }

    #[Computed]
    public function departments()
    {
        $query = Department::query();

        if (!auth()->user()->isSuperAdmin()) {
            $query->inCompany();
        }

        return $query->pluck('name', 'id');
    }

    public function toggleDay($day): void
    {
        $this->active_days[$day] = !($this->active_days[$day] ?? false);
    }

    public function save(): void
    {
        // For daily pattern, active_days not required
        if ($this->pattern_type !== 'daily') {
            if (!collect($this->active_days)->filter()->count()) {
                $this->addError('active_days', 'Select at least one active day');
                return;
            }
        }

        $validated = $this->validate();

        $department = Department::findOrFail($this->department_id);

        // Authorization check
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->belongsToCompanyId($department->company_id)) {
            abort(403, 'Unauthorized');
        }

        ShiftTemplate::create([
            'company_id' => $department->company_id,
            'department_id' => $this->department_id,
            'created_by' => auth()->id(),
            'name' => $this->name,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'shift_type' => $this->shift_type,
            'pattern_type' => $this->pattern_type,
            'active_days' => $this->pattern_type === 'daily' ? json_encode(['0' => true]) : json_encode($this->active_days),
            'duration_type' => $this->duration_type,
            'rotation_days' => $this->rotation_days,
            'days_duration' => $this->days_duration,
            'end_date' => $this->end_date,
            'description' => $this->description,
            'is_active' => true,
        ]);

        session()->flash('success', 'Shift template created successfully.');
        $this->redirectIntended(route('shifts.templates.index'));
    }

    public function render()
    {
        return view('livewire.admin.shifts.templates.create', [
            'departments' => $this->departments,
            'dayLabels' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
        ]);
    }
}
