<?php

namespace App\Livewire\Admin\Shifts;

use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use App\Models\Shift;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $search = '';

    public function delete($id): void
    {
        Shift::findOrFail($id)->delete();
        session()->flash('success', 'Shift deleted successfully.');
    }

    public function render()
    {
        $query = Shift::inCompany();

        if ($this->search) {
            $query->searchByName($this->search);
        }

        return view('livewire.admin.shifts.index', [
            'shifts' => $query->paginate(10),
        ]);
    }
}
