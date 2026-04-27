<?php

namespace App\Livewire\Admin\Contracts;

use Livewire\Component;
use App\Models\Contract;
use App\Models\Department;
use App\Models\Designation;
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
            'contract.designation_id' => 'nullable|exists:designations,id',
            'contract.start_date' => 'required|date',
            'contract.end_date' => 'nullable|date|after_or_equal:contract.start_date',
            'contract.rate_type' => 'required|in:monthly,daily',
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
        
        // Load employee's designation and department data
        if ($this->contract->employee && $this->contract->employee->designation) {
            $this->contract->designation_id = $this->contract->employee->designation_id;
            $this->department_id = $this->contract->employee->designation->department_id;
        }
    }
    public function save(): void
    {
        $this->validate();
        
        // Ensure designation_id is set from employee if empty
        if (!$this->contract->designation_id && $this->contract->employee_id) {
            $this->contract->designation_id = $this->contract->employee->designation_id;
        }
        
        $this->contract->save();
        Session::flash('success', 'Contract edited successfully.');
        $this->redirectIntended(route('contracts.index'));
    }
    public function render()
    {
        $employees = Employee::inCompany()->where('name', 'like', '%' . $this->search . '%')->get();
        $departments = Department::inCompany()->get();
        $designations = $this->department_id 
            ? Designation::where('department_id', $this->department_id)->get() 
            : collect();
            
        return view('livewire.admin.contracts.edit', [
            'employees' => $employees,
            'departments' => $departments,
            'designations' => $designations,
        ]);
    }
}
