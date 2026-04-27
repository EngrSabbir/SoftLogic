<?php

namespace App\Livewire\Admin\Employees;

use Livewire\Component;
use App\Models\Employee;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    public function mount(): void
    {
        // Only admin and HR admin can access employees list
        if (!Auth::user()->isHrAdmin()) {
            abort(403, 'Unauthorized access to employees management.');
        }
    }

    #[Computed]
    public function employees()
    {
        return Employee::inCompany()->with(['designation.department.company'])->paginate(10);
    }

    public function delete($id): void
    {
        // Only admin and HR admin can delete employees
        if (!Auth::user()->isHrAdmin()) {
            session()->flash('error', 'You do not have permission to delete employees.');
            return;
        }

        Employee::inCompany()->where('id', $id)->delete();
        session()->flash('success', 'Employee deleted successfully.');
    }

    public function render()
    {
        return view('livewire.admin.employees.index');
    }
}
