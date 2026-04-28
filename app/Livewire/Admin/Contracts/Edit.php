<?php

namespace App\Livewire\Admin\Contracts;

use Livewire\Component;
use App\Models\Contract;
use App\Models\Employee;

class Edit extends Component
{
    public $contract;
    public $employee_id = '';
    public $start_date = '';
    public $end_date = '';
    public $details = '';

    public function rules()
    {
        return [
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'details' => 'nullable|string|max:1000',
        ];
    }

    public function mount($id)
    {
        $this->contract = Contract::findOrFail($id);
        $this->employee_id = $this->contract->employee_id;
        $this->start_date = $this->contract->start_date;
        $this->end_date = $this->contract->end_date;
        $this->details = $this->contract->details ?? '';
    }

    public function save()
    {
        $this->validate();

        $this->contract->update([
            'employee_id' => $this->employee_id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'details' => $this->details,
        ]);

        session()->flash('success', 'Contract updated successfully.');

        return redirect()->route('contracts.index');
    }

    public function render()
    {
        return view('livewire.admin.contracts.edit', [
            'employees' => Employee::inCompany()->get(),
        ]);
    }
}
