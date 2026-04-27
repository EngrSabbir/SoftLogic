<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $search = '';
    protected $listeners = [
        'deleteUser' => 'delete',
        'toggleUserStatus' => 'toggleStatus',
    ];

    public function delete($id): void
    {
        $user = User::find($id);
        if ($user) {
            $user->companies()->detach();
            $user->delete();
            session()->flash('success', 'User deleted successfully.');
        }
    }

    public function toggleStatus($id): void
    {
        $user = User::find($id);
        if ($user) {
            $user->is_active = !$user->is_active;
            $user->save();
            session()->flash('success', 'User status updated.');
        }
    }

    public function render()
    {
        return view('livewire.admin.users.index', [
            'users' => User::query()
                ->when($this->search, fn ($query) => $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%'))
                ->latest()
                ->paginate(10),
        ]);
    }
}
