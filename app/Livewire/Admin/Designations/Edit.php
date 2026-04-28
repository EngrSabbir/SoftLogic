<?php

namespace App\Livewire\Admin\Designations;

use App\Models\Designation;
use App\Models\Department;
use Livewire\Component;

class Edit extends Component
{
    public $designation;
    public $name = '';
    public $department_id = '';
    public $description = '';

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'description' => 'nullable|string|max:500',
        ];
    }

    public function mount($id): void
    {
        $this->designation = Designation::find($id);
        $this->name = $this->designation->name;
        $this->department_id = $this->designation->department_id;
        $this->description = $this->designation->description ?? '';
    }

    public function save(): void
    {
        $this->validate();

        $this->designation->update([
            'name' => $this->name,
            'department_id' => $this->department_id,
            'description' => $this->description,
        ]);

        session()->flash('success', 'Designation edited successfully.');
        $this->redirectIntended(route('designations.index'));
    }

    public function render()
    {
        return view('livewire.admin.designations.edit', [
            'departments' => Department::inCompany()->get(),
        ]);
    }
}
