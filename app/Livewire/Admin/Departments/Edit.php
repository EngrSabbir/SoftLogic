<?php

namespace App\Livewire\Admin\Departments;

use App\Models\Department;
use App\Models\Employee;
use Livewire\Component;

class Edit extends Component
{

    public $department;
    public $name;
    public $manager_id;
    public $description;

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'manager_id' => 'nullable|exists:employees,id',
        ];
    }

    public function mount($id): void
    {
        $this->department = Department::find($id);
        $this->name = $this->department->name;
        $this->manager_id = $this->department->manager_id;
        $this->description = $this->department->description;
    }
    public function save(): void
    {
        $this->validate();
        $this->department->name = $this->name;
        $this->department->description = $this->description;
        $this->department->manager_id = $this->manager_id;
        $this->department->company_id = session('company_id');
        $this->department->save();
        session()->flash('success', 'Department edited successfully.');
        $this->redirectIntended(route('departments.index'));
    }
    public function render()
    {
        return view('livewire.admin.departments.edit', [
            'employees' => Employee::inCompany()->get(),
        ]);
    }
}
