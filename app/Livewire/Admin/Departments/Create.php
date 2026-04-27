<?php

namespace App\Livewire\Admin\Departments;

use Livewire\Component;
use App\Models\Department;
use App\Models\Employee;
use Livewire\Attributes\Validate;

class Create extends Component
{
    #[Validate('required|string|max:255')]
    public $name = '';

    #[Validate('nullable|string|max:1000')]
    public $description = '';

    #[Validate('nullable|exists:employees,id')]
    public $manager_id = null;

    public function save(): void
    {
        $this->validate();

        Department::create([
            'name' => $this->name,
            'description' => $this->description,
            'manager_id' => $this->manager_id,
            'company_id' => session('company_id'),
        ]);

        session()->flash('success', 'Department created successfully.');
        $this->redirectIntended(route('departments.index'));
    }

    public function render()
    {
        return view('livewire.admin.departments.create', [
            'employees' => Employee::inCompany()->get(),
        ]);
    }
}
