<?php

namespace App\Livewire\Admin\Employees;

use App\Models\Department;
use App\Models\Designation;
use Livewire\Component;
use App\Models\Employee;
use Livewire\Attributes\Validate;

class Create extends Component
{
    #[Validate('required|string|max:255')]
    public $first_name = '';

    #[Validate('required|string|max:255')]
    public $last_name = '';

    #[Validate('required|email|unique:employees,email')]
    public $email = '';

    #[Validate('nullable|string|max:20')]
    public $phone = '';

    #[Validate('required|exists:departments,id')]
    public $department_id = '';

    #[Validate('required|exists:designations,id')]
    public $designation_id = '';

    #[Validate('nullable|string|max:500')]
    public $address = '';

    public function updatedDepartmentId(): void
    {
        $this->designation_id = '';
    }

    public function save(): void
    {
        $this->validate();

        Employee::create([
            'name' => $this->first_name . ' ' . $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'designation_id' => $this->designation_id,
        ]);

        session()->flash('success', 'Employee created successfully.');
        $this->redirectIntended(route('employees.index'));
    }

    public function render()
    {
        $departments = Department::inCompany()->pluck('name', 'id');

        $designations = [];
        if ($this->department_id) {
            $designations = Designation::inCompany()
                ->where('department_id', $this->department_id)
                ->pluck('name', 'id');
        }

        return view('livewire.admin.employees.create', [
            'departments' => $departments,
            'designations' => $designations,
        ]);
    }
}
