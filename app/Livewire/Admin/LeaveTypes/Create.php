<?php

namespace App\Livewire\Admin\LeaveTypes;

use Livewire\Component;
use App\Models\LeaveType;

class Create extends Component
{
    public $name;
    public $allowed_days_per_year = 20;
    public $is_active = true;

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'allowed_days_per_year' => 'required|integer|min:1|max:365',
            'is_active' => 'boolean',
        ]);

        LeaveType::create([
            'name' => $this->name,
            'allowed_days_per_year' => $this->allowed_days_per_year,
            'is_active' => $this->is_active,
            'company_id' => session('company_id'),
        ]);

        session()->flash('success', 'Leave type created successfully.');

        return redirect()->route('leave-types.index');
    }

    public function render()
    {
        return view('livewire.admin.leave-types.create');
    }
}
