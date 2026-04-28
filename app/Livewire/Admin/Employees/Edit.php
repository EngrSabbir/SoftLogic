<?php

namespace App\Livewire\Admin\Employees;

use Livewire\Component;
use App\Models\Employee;
use App\Models\Designation;
use App\Models\Department;


class Edit extends Component
{

    public $employee;
    public $department_id;

    public function rules(): array
    {
        return [
            'employee.name' => 'required|string|max:255',
            'employee.email' => ['required', 'email', 'unique:employees,email,' . $this->employee->id],
            'employee.phone' => 'nullable|string|max:20',
            'employee.address' => 'nullable|string|max:500',
            'employee.designation_id' => 'required|exists:designations,id',
        ];
    }

    public function mount($id): void
    {
        $this->employee = Employee::find($id);
        $this->department_id = $this->employee->designation->department_id;
    }

    public function updatedDepartmentId(): void
    {
        $this->employee->designation_id = '';
    }

    public function save(): void
    {
        $this->validate();
        $this->employee->save();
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
