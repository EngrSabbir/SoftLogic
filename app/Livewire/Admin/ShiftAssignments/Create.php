<?php

namespace App\Livewire\Admin\ShiftAssignments;

use Livewire\Component;
use App\Models\ShiftAssignment;
use App\Models\Employee;
use App\Models\Shift;

class Create extends Component
{
    public $employee_id;
    public $shift_id;
    public $assigned_date;
    public $rotation_type = 'fixed';
    public $is_active = true;

    public function store()
    {
        $this->validate([
            'employee_id' => 'required|exists:employees,id',
            'shift_id' => 'required|exists:shifts,id',
            'assigned_date' => 'required|date',
            'rotation_type' => 'required|in:fixed,rotating',
            'is_active' => 'boolean',
        ]);

        ShiftAssignment::create([
            'employee_id' => $this->employee_id,
            'shift_id' => $this->shift_id,
            'assigned_date' => $this->assigned_date,
            'rotation_type' => $this->rotation_type,
            'is_active' => $this->is_active,
        ]);

        session()->flash('success', 'Shift assignment created successfully.');

        return redirect()->route('shift-assignments.index');
    }

    public function render()
    {
        return view('livewire.admin.shift-assignments.create', [
            'employees' => Employee::inCompany()->orderBy('name')->get(),
            'shifts' => Shift::inCompany()->orderBy('name')->get(),
        ]);
    }
}
