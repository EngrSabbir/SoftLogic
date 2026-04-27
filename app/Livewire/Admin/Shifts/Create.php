<?php

namespace App\Livewire\Admin\Shifts;

use App\Models\Shift;
use App\Models\Department;
use App\Models\Employee;
use App\Services\ShiftService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    #[Validate('required|integer|exists:departments,id')]
    public $department_id = '';

    #[Validate('required|date|after_or_equal:today')]
    public $shift_date = '';

    #[Validate('required|date_format:H:i|before:end_time')]
    public $start_time = '';

    #[Validate('required|date_format:H:i|after:start_time')]
    public $end_time = '';

    #[Validate('required|array|min:1')]
    public $employee_ids = [];

    #[Validate('in:morning,evening,night,custom')]
    public $shift_type = 'custom';

    #[Validate('nullable|string')]
    public $notes = '';

    protected $shiftService;

    public function boot()
    {
        $this->shiftService = new ShiftService();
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

    #[Computed]
    public function employees()
    {
        if (!$this->department_id) {
            return collect();
        }

        return Employee::whereHas('designation', function ($q) {
            $q->where('department_id', $this->department_id);
        })
        ->with('designation')
        ->pluck('name', 'id');
    }

    public function updatedDepartmentId()
    {
        $this->employee_ids = [];
    }

    public function save(): void
    {
        $validated = $this->validate();

        // Get department for company_id
        $department = Department::findOrFail($this->department_id);

        // Authorization check
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->belongsToCompanyId($department->company_id)) {
            abort(403, 'Unauthorized');
        }

        // Create shifts
        $result = $this->shiftService->bulkCreateShifts(
            $department->company_id,
            $this->department_id,
            $this->shift_date,
            $this->start_time,
            $this->end_time,
            $this->employee_ids,
            $this->shift_type
        );

        if (!empty($result['created'])) {
            session()->flash('success', count($result['created']) . ' shift(s) created successfully.');
        }

        if (!empty($result['failed'])) {
            $failedNames = collect($result['failed'])
                ->pluck('employee_name')
                ->join(', ');
            session()->flash('warning', 'Failed to create shifts for: ' . $failedNames);
        }

        $this->redirectIntended(route('shifts.index'));
    }

    public function render()
    {
        return view('livewire.admin.shifts.create', [
            'departments' => $this->departments,
            'employees' => $this->employees,
        ]);
    }
}
