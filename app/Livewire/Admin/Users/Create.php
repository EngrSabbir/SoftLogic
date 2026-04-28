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

    public function mount(): void
    {
        // Only Super Admin can access user creation
        if (!auth()->user()->isSuperAdmin()) {
            session()->flash('error', 'You do not have permission to create users.');
            $this->redirectRoute('users.index');
        }
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:' . $this->getAllowedRoles(),
            'company_id' => 'required_unless:role,super_admin|exists:companies,id',
            'is_active' => 'required|boolean',
        ];
    }

    public function save(): void
    {
        $this->validate();

        // Only Super Admin can create Super Admins
        if ($this->role === 'super_admin' && !auth()->user()->isSuperAdmin()) {
            session()->flash('error', 'Only Super Admin can create other Super Admins!');
            return;
        }

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
            'is_active' => $this->is_active,
        ]);

        // Only attach company if not Super Admin
        if ($this->role !== 'super_admin' && !empty($this->company_id)) {
            $user->companies()->attach($this->company_id);
        }

        session()->flash('success', "User created successfully as {$user->getRoleLabel()}!");
        $this->redirectRoute('users.index');
    }

    public function getAllowedRoles(): string
    {
        $currentUser = auth()->user();

        // Only Super Admin can create all roles
        if ($currentUser->isSuperAdmin()) {
            return 'super_admin,admin,hr_admin,employee';
        }

        // Regular admins cannot create users (this is enforced in mount)
        return 'employee';
    }

    public function getAvailableRoles(): array
    {
        $currentUser = auth()->user();

        // Only Super Admin can create users
        if ($currentUser->isSuperAdmin()) {
            return [
                'super_admin' => 'Super Admin',
                'admin' => 'Admin',
                'hr_admin' => 'HR Admin',
                'employee' => 'Employee',
            ];
        }

        return [];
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

