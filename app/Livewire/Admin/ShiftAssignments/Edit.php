<?php

namespace App\Livewire\Admin\ShiftAssignments;

use Livewire\Component;
use App\Models\ShiftAssignment;
use App\Models\Employee;
use App\Models\Shift;

class Edit extends Component
{
    public ShiftAssignment $assignment;

    public $employee_id;
    public $shift_id;
    public $assigned_date;
    public $rotation_type;
    public $is_active;

    public function mount($id)
    {
        $this->assignment = ShiftAssignment::findOrFail($id);

        $this->employee_id = $this->assignment->employee_id;
        $this->shift_id = $this->assignment->shift_id;
        $this->assigned_date = $this->assignment->assigned_date->format('Y-m-d');
        $this->rotation_type = $this->assignment->rotation_type;
        $this->is_active = $this->assignment->is_active;
    }

    public function update()
    {
        $this->validate([
            'employee_id' => 'required|exists:employees,id',
            'shift_id' => 'required|exists:shifts,id',
            'assigned_date' => 'required|date',
            'rotation_type' => 'required|in:fixed,rotating',
            'is_active' => 'boolean',
        ]);

        $this->assignment->update([
            'employee_id' => $this->employee_id,
            'shift_id' => $this->shift_id,
            'assigned_date' => $this->assigned_date,
            'rotation_type' => $this->rotation_type,
            'is_active' => $this->is_active,
        ]);

        session()->flash('success', 'Shift assignment updated successfully.');

        return redirect()->route('shift-assignments.index');
    }

    public function render()
    {
        return view('livewire.admin.shift-assignments.edit', [
            'employees' => Employee::inCompany()->orderBy('name')->get(),
            'shifts' => Shift::inCompany()->orderBy('name')->get(),
        ]);
    }
}
