<?php

namespace App\Livewire\Admin\Contracts;

use Livewire\Component;
use App\Models\Contract;

class Edit extends Component
{
    public Contract $contract;

    public $type;
    public $start_date;
    public $end_date;
    public $status;

    public function mount($id)
    {
        $this->contract = Contract::findOrFail($id);

        $this->type = $this->contract->type;
        $this->start_date = $this->contract->start_date;
        $this->end_date = $this->contract->end_date;
        $this->status = $this->contract->status;
    }

    public function update()
    {
        $this->validate([
            'type' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required',
        ]);

        $this->contract->update([
            'type' => $this->type,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'status' => $this->status,
        ]);

        session()->flash('success', 'Contract updated successfully.');

        return redirect()->route('contracts.index');
    }

    public function render()
    {
        return view('livewire.admin.contracts.edit');
    }
}