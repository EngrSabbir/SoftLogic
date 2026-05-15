<?php

namespace App\Livewire\Admin\Payrolls;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Payroll;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        Payroll::findOrFail($id)->delete();
        session()->flash('success', 'Payroll deleted successfully.');
    }

    public function render()
    {
        $payrolls = Payroll::with('employee')
            ->whereHas('employee', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.payrolls.index', compact('payrolls'));
    }
}
