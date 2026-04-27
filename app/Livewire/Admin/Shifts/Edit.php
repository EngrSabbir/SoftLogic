<?php

namespace App\Livewire\Admin\Shifts;

use App\Models\Shift;
use App\Models\Department;
use App\Models\Employee;
use App\Services\ShiftService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Edit extends Component
{
    public $shift;

    #[Validate('required|integer|exists:departments,id')]
    public $department_id = '';

    #[Validate('required|date')]
    public $shift_date = '';

    #[Validate('required|date_format:H:i|before:end_time')]
    public $start_time = '';

    #[Validate('required|date_format:H:i|after:start_time')]
    public $end_time = '';

    #[Validate('required|integer|exists:employees,id')]
    public $employee_id = '';

    #[Validate('in:morning,evening,night,custom')]
    public $shift_type = 'custom';

    #[Validate('in:draft,published,locked')]
    public $status = 'draft';

    #[Validate('nullable|string')]
    public $notes = '';

    protected $shiftService;

    public function mount($id): void
    {
        $this->shift = Shift::findOrFail($id);

        // Authorization check
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->belongsToCompanyId($this->shift->company_id)) {
            abort(403, 'Unauthorized');
        }

        // Populate fields
        $this->department_id = $this->shift->department_id;
        $this->shift_date = $this->shift->shift_date->toDateString();
        $this->start_time = $this->shift->start_time;
        $this->end_time = $this->shift->end_time;
        $this->employee_id = $this->shift->employee_id;
        $this->shift_type = $this->shift->shift_type;
        $this->status = $this->shift->status;
        $this->notes = $this->shift->notes;

        $this->shiftService = new ShiftService();
    }

    #[Computed]
    public function employees()
    {
        return Employee::whereHas('designation', function ($q) {
            $q->where('department_id', $this->department_id);
        })
        ->with('designation')
        ->pluck('name', 'id');
    }

    /**
     * Check if shift can be edited based on status
     */
    private function canEdit(): bool
    {
        return $this->shift->status !== 'locked' && !$this->shift->isPastAttribute;
    }

    public function save(): void
    {
        // Authorization
        if (!$this->canEdit() && auth()->user()->id !== $this->shift->created_by) {
            session()->flash('error', 'You cannot edit this shift.');
            return;
        }

        $validated = $this->validate();

        // Check for overlap when employee changes
        if ($this->employee_id !== $this->shift->employee_id) {
            $errors = $this->shiftService->validateShift(
                $this->employee_id,
                $this->shift_date,
                $this->start_time,
                $this->end_time,
                $this->shift->id
            );

            if (!empty($errors)) {
                $this->addError('employee_id', implode(', ', $errors));
                return;
            }
        }

        // Update shift
        $this->shift->update([
            'department_id' => $this->department_id,
            'shift_date' => $this->shift_date,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'employee_id' => $this->employee_id,
            'shift_type' => $this->shift_type,
            'notes' => $this->notes,
        ]);

        session()->flash('success', 'Shift updated successfully.');
        $this->redirectIntended(route('shifts.index'));
    }

    public function render()
    {
        return view('livewire.admin.shifts.edit', [
            'employees' => $this->employees,
            'canEdit' => $this->canEdit(),
        ]);
    }
}
