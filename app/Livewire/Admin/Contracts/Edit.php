<?php

namespace App\Livewire\Admin\Contracts;

use Livewire\Component;
use App\Models\Contract;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Support\Facades\Session;

class Edit extends Component
{
    public $contract;
    public $search = '';
    public $department_id;
    public function rules(): array
    {
        return [
            'contract.employee_id' => 'required',
            'contract.department_id' => 'nullable|exists:departments,id',
            'contract.start_date' => 'required|date',
            'contract.end_date' => 'nullable|date|after_or_equal:contract.start_date',
            'contract.rate_type' => 'required|numeric|min:0',
            'contract.rate' => 'required|numeric|min:0',
        ];
    }
    public function mount($id)
    {
        $this->contract = Contract::find($id);
        $this->search = $this->contract->employee->name;
        $this->department_id = $this->contract->department_id;
    }
    public function selectEmployee($id): void
    {
        $this->contract->employee_id = $id;
        $this->search = $this->contract->employee->name;
    }
    public function save(): void
    {
        $this->validate();
        $this->contract->save();
        Session::flash('success', 'Contract edited successfully.');
        $this->redirectIntended(route('contracts.index'));
    }
    public function render()
    {
        $Employees = Employee::inCompany()->searchByName($this->search)->get();
        $departments = Department::inCompany()->get();
        $desginations = $this->department_id ? Department::find($this->department_id):collect();
        return view('livewire.admin.contracts.edit', [
            'employees' => $Employees,
            'departments' => $departments,
            'designations' => $desginations,
        ]);
    }
}
