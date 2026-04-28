<?php

namespace App\Livewire\Admin\Employees;

use Livewire\Component;
use App\Models\Employee;
use App\Models\Designation;
use App\Models\Department;


class Edit extends Component
{
    public $employee;
    public $name = '';
    public $email = '';
    public $phone = '';
    public $address = '';
    public $department_id = '';
    public $designation_id = '';

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $this->employee->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'designation_id' => 'required|exists:designations,id',
            'department_id' => 'required|exists:departments,id',
        ];
    }

    public function mount($id): void
    {
        $this->employee = Employee::find($id);
        $this->name = $this->employee->name;
        $this->email = $this->employee->email;
        $this->phone = $this->employee->phone;
        $this->address = $this->employee->address;
        $this->designation_id = $this->employee->designation_id;
        $this->department_id = $this->employee->designation->department_id;
    }

    public function save(): void
    {
        $this->validate();

        $this->employee->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'designation_id' => $this->designation_id,
        ]);

        session()->flash('success', 'Employee edited successfully.');
        $this->redirectIntended(route('employees.index'));
    }

    public function render()
    {
        $designations = Designation::inCompany()->where('department_id', $this->department_id)->get();
        return view('livewire.admin.employees.edit', [
            'designations' => $designations,
            'departments' => Department::inCompany()->get(),
        ]);
    }
}
