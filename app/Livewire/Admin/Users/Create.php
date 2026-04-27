<?php

namespace App\Livewire\Admin\Users;

use App\Models\Company;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class Create extends Component
{
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $role = 'employee';
    public $company_id = '';
    public $is_active = true;

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:' . $this->getAllowedRoles(),
            'company_id' => 'nullable|exists:companies,id',
            'is_active' => 'required|boolean',
        ];
    }

    public function save(): void
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
            'is_active' => $this->is_active,
        ]);

        if (!empty($this->company_id)) {
            $user->companies()->attach($this->company_id);
        }

        session()->flash('success', 'User created successfully!');
        $this->redirectRoute('users.index');
    }

    public function getAllowedRoles(): string
    {
        $currentUser = auth()->user();
        $roleHierarchy = [
            'super_admin' => ['super_admin', 'admin', 'manager', 'employee'],
            'admin' => ['admin', 'manager', 'employee'],
            'manager' => ['manager', 'employee'],
            'employee' => [],
        ];

        $allowed = $roleHierarchy[$currentUser->role] ?? [];
        return implode(',', $allowed);
    }

    public function getAvailableRoles(): array
    {
        $currentUser = auth()->user();
        $roleHierarchy = [
            'super_admin' => [
                'admin' => 'Admin',
                'manager' => 'Manager',
                'employee' => 'Employee',
            ],
            'admin' => [
                'manager' => 'Manager',
                'employee' => 'Employee',
            ],
            'manager' => [
                'employee' => 'Employee',
            ],
            'employee' => [],
        ];

        return $roleHierarchy[$currentUser->role] ?? [];
    }

    public function render()
    {
        $availableRoles = $this->getAvailableRoles();

        if (empty($availableRoles)) {
            session()->flash('error', 'You do not have permission to create users.');
            return $this->redirectRoute('users.index');
        }

        return view('livewire.admin.users.create', [
            'companies' => Company::all(),
            'availableRoles' => $availableRoles,
        ]);
    }
}


