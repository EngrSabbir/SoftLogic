<?php

namespace App\Livewire\Admin\Employees;

use Livewire\Component;
use App\Models\Employee;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    #[Computed]
    public function employees()
    {
        return Employee::inCompany()->with(['designation.department.company'])->paginate(10);
    }

    public function delete($id): void
    {
        Employee::inCompany()->where('id', $id)->delete();
        session()->flash('success', 'Employee deleted successfully.');
    }

    public function render()
    {
        return view('livewire.admin.employees.index');
    }
}
