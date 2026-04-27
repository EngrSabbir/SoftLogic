<?php

namespace App\Livewire\Admin\ShiftAssignments;

use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use App\Models\ShiftAssignment;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $search = '';

    public function delete($id): void
    {
        ShiftAssignment::findOrFail($id)->delete();
        session()->flash('success', 'Shift assignment deleted successfully.');
    }

    public function render()
    {
        return view('livewire.admin.shift-assignments.index', [
            'assignments' => ShiftAssignment::inCompany()
                ->with(['employee', 'shift'])
                ->paginate(10),
        ]);
    }
}
