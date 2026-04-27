<?php

namespace App\Livewire\Admin\Employees;

use App\Models\Department;
use App\Models\Designation;
use Livewire\Component;
use App\Models\Employee;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Create extends Component
{
    #[Validate('required|string|max:255')]
    public $first_name = '';

    #[Validate('required|string|max:255')]
    public $last_name = '';

    #[Validate('required|email|unique:employees,email')]
    public $email = '';

    #[Validate('nullable|string|max:20')]
    public $phone = '';

    #[Validate('required|exists:departments,id')]
    public $department_id = '';

    #[Validate('required|exists:designations,id')]
    public $designation_id = '';

    #[Validate('nullable|string|max:500')]
    public $address = '';

    #[Validate('boolean')]
    public $create_login = false;

    #[Validate('required_if:create_login,true|string|min:8|max:255')]
    public $password = '';

    #[Validate('required_if:create_login,true|string|max:255')]
    public $role = 'employee';

    public function updatedDepartmentId(): void
    {
        $this->designation_id = '';
    }

    public function updateDesignationFromDepartment(): void
    {
        // This is called when designation is selected
    }

    public function save(): void
    {
        $user = Auth::user();
        if (! ($user?->isSuperAdmin() || $user?->isAdmin() || $user?->isHrAdmin())) {
            abort(403);
        }

        $this->validate();

        $designation = Designation::find($this->designation_id);
        $companyId = $designation?->department?->company_id;
        if (! $user->isSuperAdmin() && ! $user->belongsToCompanyId($companyId)) {
            abort(403);
        }

        $employee = Employee::create([
            'name' => $this->first_name . ' ' . $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'designation_id' => $this->designation_id,
        ]);

        // Create user account if toggle is enabled
        if ($this->create_login) {
            $newUser = User::create([
                'name' => $employee->name,
                'email' => $employee->email,
                'password' => Hash::make($this->password),
                'role' => $this->role,
                'is_active' => true,
                'company_id' => $companyId,
            ]);
            
            // Link the user to the employee if needed (optional)
            // $employee->update(['user_id' => $newUser->id]);
        }

        session()->flash('success', 'Employee created successfully.' . ($this->create_login ? ' Login credentials have been set.' : ''));
        $this->redirectIntended(route('employees.index'));
    }

    public function render()
    {
        $departments = Department::inCompany()->pluck('name', 'id');

        $designations = [];
        if ($this->department_id) {
            $designations = Designation::inCompany()
                ->where('department_id', $this->department_id)
                ->pluck('name', 'id');
        }

        // Define role options based on authenticated user role
        $roleOptions = [];
        $user = Auth::user();
        
        if ($user->isSuperAdmin()) {
            $roleOptions = [
                'employee' => __('Employee'),
                'admin' => __('Admin'),
                'hr_admin' => __('HR Admin'),
                'account_admin' => __('Account Admin'),
                'super_admin' => __('Super Admin'),
            ];
        } elseif ($user->isAdmin()) {
            $roleOptions = [
                'employee' => __('Employee'),
                'admin' => __('Admin'),
                'hr_admin' => __('HR Admin'),
                'account_admin' => __('Account Admin'),
            ];
        } elseif ($user->isHrAdmin()) {
            $roleOptions = [
                'employee' => __('Employee'),
                'hr_admin' => __('HR Admin'),
            ];
        } elseif ($user->isAccountAdmin()) {
            $roleOptions = [
                'employee' => __('Employee'),
                'account_admin' => __('Account Admin'),
            ];
        } else {
            $roleOptions = [
                'employee' => __('Employee'),
            ];
        }

        return view('livewire.admin.employees.create', [
            'departments' => $departments,
            'designations' => $designations,
            'roleOptions' => $roleOptions,
        ]);
    }
}
