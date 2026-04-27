<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->isSuperAdmin()) {
                abort(403, 'Only Super Admins can manage permissions.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $permissions = Permission::orderBy('created_at', 'desc')->paginate(25);
        $roles = ['super_admin', 'admin', 'hr_admin', 'account_admin', 'employee'];
        return view('permissions.index', compact('permissions', 'roles'));
    }

    public function create()
    {
        $roles = ['super_admin', 'admin', 'hr_admin', 'account_admin', 'employee'];
        return view('permissions.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'description' => 'nullable|string|max:500',
            'roles' => 'array|required',
            'roles.*' => 'string|in:super_admin,admin,hr_admin,account_admin,employee',
            'is_visible' => 'boolean',
                    'is_bad' => 'boolean',
        ]);

        $permission = Permission::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'is_visible' => $validated['is_visible'] ?? true,
                    'is_bad' => $validated['is_bad'] ?? false,
        ]);

        if (!empty($validated['roles'])) {
            foreach ($validated['roles'] as $role) {
                DB::table('role_permission')->insert([
                    'role' => $role,
                    'permission_id' => $permission->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return redirect()->route('permissions.index')->with('success', 'Permission created successfully.');
    }

    public function edit($id)
    {
        $permission = Permission::findOrFail($id);
        $roles = ['super_admin', 'admin', 'hr_admin', 'account_admin', 'employee'];
        $assignedRoles = DB::table('role_permission')->where('permission_id', $id)->pluck('role')->toArray();

        return view('permissions.edit', compact('permission', 'roles', 'assignedRoles'));
    }

    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $id,
                        'is_bad' => 'boolean',
            'description' => 'nullable|string|max:500',
            'roles' => 'array|required',
            'roles.*' => 'string|in:super_admin,admin,hr_admin,account_admin,employee',
            'is_visible' => 'boolean',
        ]);

        $permission->update([
                        'is_bad' => $validated['is_bad'] ?? false,
            'name' => $validated['name'],
            'description' => $validated['description'],
            'is_visible' => $validated['is_visible'] ?? true,
        ]);

        // Update role assignments
        DB::table('role_permission')->where('permission_id', $id)->delete();

        if (!empty($validated['roles'])) {
            foreach ($validated['roles'] as $role) {
                DB::table('role_permission')->insert([
                    'role' => $role,
                    'permission_id' => $permission->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return redirect()->route('permissions.index')->with('success', 'Permission updated successfully.');
    }

    public function destroy($id)
    {
        $permission = Permission::findOrFail($id);

        DB::table('role_permission')->where('permission_id', $id)->delete();
        $permission->delete();

        return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully.');
    }

public function toggleVisibility($id)
{
    $permission = Permission::findOrFail($id);
    $permission->is_visible = !$permission->is_visible;
    $permission->save();

    $status = $permission->is_visible ? 'visible' : 'hidden';
    return redirect()->route('permissions.index')->with('success', 'Permission is now ' . $status . '.');
}

public function toggleBad($id)
    {
        $permission = Permission::findOrFail($id);
        $permission->is_bad = !$permission->is_bad;
        $permission->save();

        $status = $permission->is_bad ? 'marked as bad' : 'unmarked from bad';
        return redirect()->route('permissions.index')->with('success', 'Permission ' . $status . ' successfully.');
    }
}

