<?php

namespace App\Livewire\Admin\Departments;

use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use App\Models\Department;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;
    public function delete($id): void
    {
        Department::find($id)->delete();
        session()->flash('success', 'Department deleted successfully.');
    }

    public function render()
    {
        return view('livewire.admin.departments.index', [
            'departments' => Department::inCompany()->paginate(10),
        ]);
    }
}
