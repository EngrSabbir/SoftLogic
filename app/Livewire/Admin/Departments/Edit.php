<?php

namespace App\Livewire\Admin\Departments;

use Livewire\Component;
use App\Models\Department;

class Edit extends Component
{

    public $department;
    public function rules(): array
    {
        return [
            'department.name' => 'required|string|max:255',
        ];
    }
    public function mount($id): void
    {
        $this->department = Department::find($id);
    }
    public function save(): void
    {
        $this->validate();
        $this->department->company_id = session('company_id');
        $this->department->save();
        session()->flash('success', 'Department edited successfully.');
        $this->redirectIntended(route('departments.index'));
    }
    public function render()
    {
        return view('livewire.admin.departments.edit');
    }
}
