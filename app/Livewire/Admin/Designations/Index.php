<?php

namespace App\Livewire\Admin\Designations;

use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use App\Models\Designation;

class Index extends Component
{

    use WithPagination, WithoutUrlPagination;
    public function delete($id): void
    {
        Designation::find($id)->delete();
        session()->flash('success', 'Designations deleted successfully.');
    }
    public function render()
    {
        return view('livewire.admin.designations.index', [
            'designations' => Designation::inCompany()->paginate(10),
        ]);
    }
}
