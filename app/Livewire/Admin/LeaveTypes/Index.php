<?php

namespace App\Livewire\Admin\LeaveTypes;

use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use App\Models\LeaveType;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $search = '';

    public function delete($id): void
    {
        LeaveType::findOrFail($id)->delete();
        session()->flash('success', 'Leave type deleted successfully.');
    }

    public function render()
    {
        $query = LeaveType::inCompany();

        if ($this->search) {
            $query->searchByName($this->search);
        }

        return view('livewire.admin.leave-types.index', [
            'leaveTypes' => $query->paginate(10),
        ]);
    }
}
