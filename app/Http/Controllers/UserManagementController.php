<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserManagementController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Prefer explicitly selected company from session, fall back to the
        // first company the current user belongs to. This avoids returning
        // an empty set when session('company_id') is not set.
        $companyId = session('company_id') ?? $user->companies()->value('companies.id');

        if ($user->isSuperAdmin()) {
            $query = User::orderBy('id', 'desc');
        } else if ($user->isAdmin() || $user->isHrAdmin() || $user->isAccountAdmin()) {
            // scope users to the current company
            $query = User::whereHas('companies', function ($q) use ($companyId) {
                $q->where('companies.id', $companyId);
            })->orderBy('id', 'desc');
        } else {
            // Employee cannot view user management
            abort(403);
        }

        $users = $query->paginate(25);
        return view('user_management.index', compact('users'));
    }

    public function create()
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            $companies = \App\Models\Company::all();
            $roles = ['admin', 'hr_admin', 'account_admin', 'employee'];
        } else if ($user->isAdmin() || $user->isHrAdmin() || $user->isAccountAdmin()) {
            $companyId = session('company_id');
            $companies = \App\Models\Company::where('id', $companyId)->get();
            $roles = ['hr_admin', 'account_admin', 'employee'];
        } else {
            abort(403);
        }

        return view('user_management.create', compact('companies', 'roles'));
    }

    public function store(Request $request)
    {
        $current = Auth::user();

        if ($current->isSuperAdmin()) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8',
                'role' => 'required|in:admin,hr_admin,account_admin,employee',
                'company_id' => 'required|exists:companies,id',
                'is_active' => 'boolean',
            ]);
        } else if ($current->isAdmin() || $current->isHrAdmin() || $current->isAccountAdmin()) {
            $companyId = session('company_id');
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8',
                'role' => 'required|in:hr_admin,account_admin,employee',
                'is_active' => 'boolean',
            ]);
            $validated['company_id'] = $companyId;
        } else {
            abort(403);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        $user->companies()->attach($validated['company_id']);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function roles()
    {
        // Hard-coded roles list matching seeder
        $roles = ['super_admin','admin','hr_admin','account_admin','employee'];
        return view('user_management.roles', compact('roles'));
    }

    public function edit($id)
    {
        $target = User::findOrFail($id);
        $current = Auth::user();
        $companyId = session('company_id');

        if ($current->isSuperAdmin()) {
            $companies = \App\Models\Company::all();
            $roles = ['admin', 'hr_admin', 'account_admin', 'employee'];
            $userCompanies = $target->companies()->pluck('companies.id')->toArray();
        } else if ($current->isAdmin() || $current->isHrAdmin() || $current->isAccountAdmin()) {
            if (! $target->belongsToCompanyId($companyId)) {
                abort(403);
            }
            if ($target->role === 'admin') {
                abort(403, 'Cannot edit admin users from lower role.');
            }
            $companies = \App\Models\Company::where('id', $companyId)->get();
            $roles = ['hr_admin', 'account_admin', 'employee'];
            $userCompanies = $target->companies()->pluck('companies.id')->toArray();
        } else {
            abort(403);
        }

        return view('user_management.edit', ['user' => $target, 'companies' => $companies, 'roles' => $roles, 'userCompanies' => $userCompanies]);
    }

    public function update(Request $request, $id)
    {
        $target = User::findOrFail($id);
        $current = Auth::user();
        $companyId = session('company_id');

        if ($current->isSuperAdmin()) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,'.$id,
                'role' => 'required|in:admin,hr_admin,account_admin,employee',
                'is_active' => 'boolean',
                'companies' => 'required|array|min:1',
                'companies.*' => 'exists:companies,id',
            ]);

            // Update user companies
            $target->companies()->sync($validated['companies']);
        } else if ($current->isAdmin() || $current->isHrAdmin() || $current->isAccountAdmin()) {
            if (! $target->belongsToCompanyId($companyId)) {
                abort(403);
            }
            if ($target->role === 'admin') {
                abort(403, 'Cannot edit admin users from lower role.');
            }
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,'.$id,
                'role' => 'required|in:hr_admin,account_admin,employee',
                'is_active' => 'boolean',
            ]);
        } else {
            abort(403);
        }

        $target->update($validated);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function toggleStatus($id)
    {
        $target = User::findOrFail($id);
        $current = Auth::user();
        $companyId = session('company_id');

        if ($current->isSuperAdmin()) {
            // allowed
        } else if ($current->isAdmin() || $current->isHrAdmin() || $current->isAccountAdmin()) {
            if (! $target->belongsToCompanyId($companyId)) {
                abort(403);
            }
            if ($target->role === 'admin') {
                abort(403, 'Cannot manage admin users from lower role.');
            }
        } else {
            abort(403);
        }

        $target->update(['is_active' => ! $target->is_active]);

        $status = $target->is_active ? 'activated' : 'deactivated';
        return redirect()->route('users.index')->with('success', 'User '.$status.' successfully.');
    }

    public function resetPassword(Request $request, $id)
    {
        $target = User::findOrFail($id);
        $current = Auth::user();
        $companyId = session('company_id');

        if ($current->isSuperAdmin()) {
            // allowed
        } else if ($current->isAdmin() || $current->isHrAdmin() || $current->isAccountAdmin()) {
            if (! $target->belongsToCompanyId($companyId)) {
                abort(403);
            }
            if ($target->role === 'admin') {
                abort(403, 'Cannot reset admin user password from lower role.');
            }
        } else {
            abort(403);
        }

        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $target->update([
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
        ]);

        return redirect()->route('users.edit', $id)->with('success', 'User password reset successfully.');
    }

    public function destroy($id)
    {
        $target = User::findOrFail($id);
        $current = Auth::user();
        $companyId = session('company_id');

        if ($current->isSuperAdmin()) {
            // SuperAdmin can delete any user except themselves
            if ($current->id === $target->id) {
                abort(403, 'Cannot delete your own account.');
            }
        } else if ($current->isAdmin() || $current->isHrAdmin() || $current->isAccountAdmin()) {
            // Only admins in the same company can delete
            if (! $target->belongsToCompanyId($companyId)) {
                abort(403);
            }
            if ($target->role === 'admin' || $target->id === $current->id) {
                abort(403, 'Cannot delete this user.');
            }
        } else {
            abort(403);
        }

        // Detach from companies before deleting
        $target->companies()->detach();
        $target->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
