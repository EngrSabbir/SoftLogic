<?php

namespace App\Livewire\Admin\Employees;

use Livewire\Component;
use Livewire\Attributes\Validate;
use App\Models\Employee;
use App\Models\Designation;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;


class Edit extends Component
{
    public $employee;
    public $department_id;
    public $employeeId;

    #[Validate('required|string|max:255')]
    public $name = '';

    #[Validate('required|email')]
    public $email = '';

    #[Validate('nullable|string|max:20')]
    public $phone = '';

    #[Validate('nullable|string|max:500')]
    public $address = '';

    #[Validate('required|exists:designations,id')]
    public $designation_id = '';

    public function mount($id): void
    {
        $this->employeeId = $id;
        $this->employee = Employee::find($id);

        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        if ($user->isSuperAdmin()) {
            // allowed
        } elseif ($user->isEmployee()) {
            if (! $this->employee || $this->employee->email !== $user->email) {
                abort(403);
            }
        } elseif ($user->isAdmin() || $user->isHrAdmin()) {
            if (! $this->employee || ! $user->belongsToCompanyId($this->employee->designation?->department?->company_id)) {
                abort(403);
            }
        } else {
            abort(403);
        }

        if ($this->employee) {
            $this->name = $this->employee->name;
            $this->email = $this->employee->email;
            $this->phone = $this->employee->phone;
            $this->address = $this->employee->address;
            $this->designation_id = $this->employee->designation_id;
            $this->department_id = $this->employee->designation->department_id;
        }
    }

    public function save(): void
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        if (! $user->isSuperAdmin()) {
            if ($user->isEmployee() && $this->employee->email !== $user->email) {
                abort(403);
            }
            if (($user->isAdmin() || $user->isHrAdmin()) && ! $user->belongsToCompanyId($this->employee->designation?->department?->company_id)) {
                abort(403);
            }
        }

        $this->validate();

        $this->employee->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'designation_id' => $this->designation_id,
        ]);

        session()->flash('success', 'Employee updated successfully.');
        $this->redirectIntended(route('employees.index'));
    }

    public function updateDepartmentFromDesignation(): void
    {
        if ($this->designation_id) {
            $designation = Designation::find($this->designation_id);
            if ($designation) {
                $this->department_id = $designation->department_id;
            }
        }
    }

    public function updatedDepartmentId(): void
    {
        $this->designation_id = '';
    }

    public function render()
    {
        $designations = Designation::inCompany()->where('department_id', $this->department_id)->get();
        return view('livewire.admin.employees.edit', [
            'designations' => $designations,
            'departments' => Department::inCompany()->get(),
        ]);
    }
}
