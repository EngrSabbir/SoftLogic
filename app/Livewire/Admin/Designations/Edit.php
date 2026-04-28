<?php

namespace App\Livewire\Admin\Designations;

use App\Models\Designation;
use App\Models\Department;
use Livewire\Component;

class Edit extends Component
{

    public $designation;
    public function rules(): array
    {
        return [
            'designation.name' => 'required|string|max:255',
            'designation.department_id' => 'required|exists:departments,id,except,' . $this->designation->id,
        ];
    }
    public function mount($id): void
    {
        $this->designation = Designation::find($id);
    }
    public function save(): void
    {
        $this->validate();
        $this->designation->save();
        session()->flash('success', 'Designation edited successfully.');
        $this->redirectIntended(route('designations.index'));
    }
    public function render()
    {
        $departments = Department::inCompany()->get();
        return view('livewire.admin.designations.edit', compact('departments'));
    }
}
