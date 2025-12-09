<?php

namespace App\Livewire\Admin\Departments;

use Livewire\Component;
use App\Models\Department;
use Livewire\Attributes\Validate;

class Create extends Component
{
    #[Validate('required|string|max:255')]
    public $name = '';

    #[Validate('nullable|string|max:500')]
    public $description = '';

    public function save(): void
    {
        $this->validate();

        Department::create([
            'name' => $this->name,
            'description' => $this->description,
            'company_id' => session('company_id'),
        ]);

        session()->flash('success', 'Department created successfully.');
        $this->redirectIntended(route('departments.index'));
    }

    public function render()
    {
        return view('livewire.admin.departments.create');
    }
}

