<?php

namespace App\Livewire\Admin\Shifts;

use Livewire\Component;
use App\Models\Shift;

class Create extends Component
{
    public $name;
    public $start_time;
    public $end_time;
    public $description;
    public $is_active = true;

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        Shift::create([
            'name' => $this->name,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'description' => $this->description,
            'is_active' => $this->is_active,
            'company_id' => session('company_id'),
        ]);

        session()->flash('success', 'Shift created successfully.');

        return redirect()->route('shifts.index');
    }

    public function render()
    {
        return view('livewire.admin.shifts.create');
    }
}
