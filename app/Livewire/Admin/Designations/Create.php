<?php

namespace App\Livewire\Admin\Designations;

use App\Models\Designation;
use App\Models\Department;
use Livewire\Component;
use Livewire\Attributes\Validate;

class Create extends Component
{
    #[Validate('required|string|max:255')]
    public $name = '';

    #[Validate('required|exists:departments,id')]
    public $department_id = '';

    #[Validate('nullable|string|max:500')]
    public $description = '';

    public function save(): void
    {
        $this->validate();

        Designation::create([
            'name' => $this->name,
            'department_id' => $this->department_id,
            'description' => $this->description,
        ]);

        session()->flash('success', 'Designation created successfully.');
        $this->redirectIntended(route('designations.index'));
    }

    public function render()
    {
        $departments = Department::inCompany()->pluck('name', 'id');

        return view('livewire.admin.designations.create', [
            'departments' => $departments,
        ]);
    }
}
