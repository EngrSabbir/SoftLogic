<?php

namespace App\Livewire\Admin\Contracts;

use Livewire\Component;
use App\Models\Contract;
use App\Models\Employee;

class Create extends Component
{
    public $employee_id;
    public $type;
    public $start_date;
    public $end_date;
    public $status = 'active';

    public function store()
    {
        $this->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required',
        ]);

        Contract::create([
            'employee_id' => $this->employee_id,
            'type' => $this->type,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'status' => $this->status,
        ]);

        session()->flash('success', 'Contract created successfully.');

        return redirect()->route('contracts.index');
    }

    public function render()
    {
        return view('livewire.admin.contracts.create', [
            'employees' => Employee::orderBy('name')->get()
        ]);
    }
}