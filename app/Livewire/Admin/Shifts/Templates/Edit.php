<?php

namespace App\Livewire\Admin\Shifts\Templates;

use App\Models\ShiftTemplate;
use App\Models\Department;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Edit extends Component
{
    public $template;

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

    #[Validate('in:weekly,bi_weekly')]
    public $pattern_type = 'weekly';

    public $active_days = [];

    #[Validate('nullable|string')]
    public $description = '';

    #[Validate('boolean')]
    public $is_active = true;

    public function mount($id): void
    {
        $this->template = ShiftTemplate::findOrFail($id);

        // Authorization check
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->belongsToCompanyId($this->template->company_id)) {
            abort(403, 'Unauthorized');
        }

        // Populate fields
        $this->department_id = $this->template->department_id;
        $this->name = $this->template->name;
        $this->start_time = $this->template->start_time;
        $this->end_time = $this->template->end_time;
        $this->shift_type = $this->template->shift_type;
        $this->pattern_type = $this->template->pattern_type;
        $this->active_days = $this->template->active_days ?? [];
        $this->description = $this->template->description;
        $this->is_active = $this->template->is_active;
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
        // Check that at least one day is selected
        if (!collect($this->active_days)->filter()->count()) {
            $this->addError('active_days', 'Select at least one active day');
            return;
        }

        $validated = $this->validate();

        $this->template->update([
            'name' => $this->name,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'shift_type' => $this->shift_type,
            'pattern_type' => $this->pattern_type,
            'active_days' => json_encode($this->active_days),
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        session()->flash('success', 'Shift template updated successfully.');
        $this->redirectIntended(route('shifts.templates.index'));
    }

    public function render()
    {
        return view('livewire.admin.shifts.templates.edit', [
            'departments' => $this->departments,
            'dayLabels' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
        ]);
    }
}
