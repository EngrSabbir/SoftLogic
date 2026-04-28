<?php

namespace App\Livewire\Admin\Users;

use App\Models\Company;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class Edit extends Component
{
    public $user;
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $role = 'employee';
    public $company_id = '';
    public $is_active = true;

    public function mount($id)
    {
        // Only Super Admin can edit users
        if (!auth()->user()->isSuperAdmin()) {
            session()->flash('error', 'You do not have permission to edit users.');
            return $this->redirectRoute('users.index');
        }

        $this->user = User::find($id);
        if (!$this->user) {
            session()->flash('error', 'User not found.');
            return $this->redirectRoute('users.index');
        }

        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->role = $this->user->role;
        $this->is_active = $this->user->is_active;
        $this->company_id = $this->user->companies->first()?->id ?? '';
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $this->user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:super_admin,admin,hr_admin,employee',
            'company_id' => 'required_unless:role,super_admin|exists:companies,id',
            'is_active' => 'required|boolean',
        ];
    }

    public function save(): void
    {
        $this->validate();

        // Only Super Admin can change user role to Super Admin
        if ($this->role === 'super_admin' && $this->user->role !== 'super_admin' && !auth()->user()->isSuperAdmin()) {
            session()->flash('error', 'Only Super Admin can promote users to Super Admin!');
            return;
        }

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'is_active' => $this->is_active,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        $this->user->update($data);

        // Only attach company if not Super Admin
        if ($this->role !== 'super_admin' && !empty($this->company_id)) {
            $this->user->companies()->sync([$this->company_id]);
        } else {
            $this->user->companies()->sync([]);
        }

        session()->flash('success', "User updated successfully as {$this->user->getRoleLabel()}!");
        $this->redirectRoute('users.index');
    }

    public function render()
    {
        return view('livewire.admin.users.edit', [
            'companies' => Company::all(),
        ]);
    }
}
