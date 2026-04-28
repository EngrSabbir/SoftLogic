<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $search = '';
    protected $listeners = [
        'deleteUser' => 'delete',
        'toggleUserStatus' => 'toggleStatus',
    ];

    public function mount(): void
    {
        // Only admin users can access users management
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access to user management.');
        }
    }

    public function delete($id): void
    {
        // Only admin users can delete
        if (!Auth::user()->isAdmin()) {
            session()->flash('error', 'You do not have permission to delete users.');
            return;
        }

        $user = User::find($id);
        if ($user) {
            $user->companies()->detach();
            $user->delete();
            session()->flash('success', 'User deleted successfully.');
        }
    }

    public function toggleStatus($id): void
    {
        // Only admin users can toggle status
        if (!Auth::user()->isAdmin()) {
            session()->flash('error', 'You do not have permission to change user status.');
            return;
        }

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
                ->when(!Auth::user()->isSuperAdmin(), function ($query) {
                    // Normal Admins see only users from their company
                    return $query->whereHas('companies', function ($q) {
                        $q->where('companies.id', session('company_id'));
                    });
                })
                ->when($this->search, fn ($query) => $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%'))
                ->latest()
                ->paginate(10),
        ]);
    }
}
