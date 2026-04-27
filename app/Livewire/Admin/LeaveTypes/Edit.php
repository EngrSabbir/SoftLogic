<?php

namespace App\Livewire\Admin\LeaveTypes;

use Livewire\Component;
use App\Models\LeaveType;

class Edit extends Component
{
    public LeaveType $leaveType;

    public $name;
    public $allowed_days_per_year;
    public $is_active;

    public function mount($id)
    {
        $this->leaveType = LeaveType::findOrFail($id);

        $this->name = $this->leaveType->name;
        $this->allowed_days_per_year = $this->leaveType->allowed_days_per_year;
        $this->is_active = $this->leaveType->is_active;
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'allowed_days_per_year' => 'required|integer|min:1|max:365',
            'is_active' => 'boolean',
        ]);

        $this->leaveType->update([
            'name' => $this->name,
            'allowed_days_per_year' => $this->allowed_days_per_year,
            'is_active' => $this->is_active,
        ]);

        session()->flash('success', 'Leave type updated successfully.');

        return redirect()->route('leave-types.index');
    }

    public function render()
    {
        return view('livewire.admin.leave-types.edit');
    }
}
