<?php

namespace App\Livewire\Admin\Departments;

use Livewire\Component;
use App\Models\Department;

class Edit extends Component
{
    public $department;
    public $name = '';
    public $description = '';

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ];
    }

    public function mount($id): void
    {
        $this->department = Department::find($id);
        $this->name = $this->department->name;
        $this->description = $this->department->description ?? '';
    }

    public function save(): void
    {
        $this->validate();

        $this->department->update([
            'name' => $this->name,
            'description' => $this->description,
            'company_id' => session('company_id'),
        ]);

        session()->flash('success', 'Department edited successfully.');
        $this->redirectIntended(route('departments.index'));
    }

    public function render()
    {
        return view('livewire.admin.departments.edit');
    }
}
