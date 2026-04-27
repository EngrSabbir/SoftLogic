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
            'role' => 'required|in:super_admin,admin,manager,employee',
            'company_id' => 'nullable|exists:companies,id',
            'is_active' => 'required|boolean',
        ];
    }

    public function save(): void
    {
        $this->validate();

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
        if (!empty($this->company_id)) {
            $this->user->companies()->sync([$this->company_id]);
        } else {
            $this->user->companies()->sync([]);
        }

        session()->flash('success', 'User updated successfully!');
        $this->redirectRoute('users.index');
    }

    public function render()
    {
        return view('livewire.admin.users.edit', [
            'companies' => Company::all(),
        ]);
    }
}

