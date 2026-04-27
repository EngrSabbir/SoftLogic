<?php

namespace App\Livewire\Admin\Shifts;

use Livewire\Component;
use App\Models\Shift;

class Edit extends Component
{
    public Shift $shift;

    public $name;
    public $start_time;
    public $end_time;
    public $description;
    public $is_active;

    public function mount($id)
    {
        $this->shift = Shift::findOrFail($id);

        $this->name = $this->shift->name;
        $this->start_time = $this->shift->start_time;
        $this->end_time = $this->shift->end_time;
        $this->description = $this->shift->description;
        $this->is_active = $this->shift->is_active;
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $this->shift->update([
            'name' => $this->name,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        session()->flash('success', 'Shift updated successfully.');

        return redirect()->route('shifts.index');
    }

    public function render()
    {
        return view('livewire.admin.shifts.edit');
    }
}
