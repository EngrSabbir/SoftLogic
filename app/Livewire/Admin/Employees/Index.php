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

    public $search = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    #[Computed]
    public function employees()
    {
        $user = Auth::user();
        $query = Employee::query();

        if ($user && $user->role === 'super-admin') {
            $query->with(['designation.department.company']);
        } elseif ($user && $user->role === 'employee') {
            $query->where('email', $user->email)->with(['designation.department.company']);
        } else {
            $query->inCompany()->with(['designation.department.company']);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('phone', 'like', '%' . $this->search . '%')
                  ->orWhere('id', 'like', '%' . $this->search . '%');
            });
        }

        return $query->paginate(10);
    }

    public function delete($id): void
    {
        $user = Auth::user();
        $employee = Employee::find($id);
        if (! $employee) {
            return;
        }

        if ($user && $user->role === 'super-admin') {
            $employee->delete();
        } elseif (($user && ($user->role === 'admin' || $user->role === 'hr-admin')) && $employee->designation?->department?->company_id === session('company_id')) {
            $employee->delete();
        } else {
            abort(403);
        }

        session()->flash('success', 'Employee deleted successfully.');
    }

    public function render()
    {
        return view('livewire.admin.employees.index');
    }
}
