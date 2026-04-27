<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'create_users', 'description' => 'Create new users', 'roles' => ['super_admin', 'admin', 'hr_admin']],
            ['name' => 'edit_users', 'description' => 'Edit user information', 'roles' => ['super_admin', 'admin', 'hr_admin']],
            ['name' => 'delete_users', 'description' => 'Delete users', 'roles' => ['super_admin', 'admin']],
            ['name' => 'view_users', 'description' => 'View user list', 'roles' => ['super_admin', 'admin', 'hr_admin', 'account_admin']],

            ['name' => 'create_employees', 'description' => 'Create new employees', 'roles' => ['super_admin', 'admin', 'hr_admin']],
            ['name' => 'edit_employees', 'description' => 'Edit employee information', 'roles' => ['super_admin', 'admin', 'hr_admin']],
            ['name' => 'delete_employees', 'description' => 'Delete employees', 'roles' => ['super_admin', 'admin']],
            ['name' => 'view_employees', 'description' => 'View employee list', 'roles' => ['super_admin', 'admin', 'hr_admin', 'account_admin', 'employee']],

            ['name' => 'create_payroll', 'description' => 'Create payroll records', 'roles' => ['super_admin', 'admin', 'account_admin']],
            ['name' => 'edit_payroll', 'description' => 'Edit payroll records', 'roles' => ['super_admin', 'admin', 'account_admin']],
            ['name' => 'delete_payroll', 'description' => 'Delete payroll records', 'roles' => ['super_admin', 'admin']],
            ['name' => 'view_payroll', 'description' => 'View payroll records', 'roles' => ['super_admin', 'admin', 'account_admin']],

            ['name' => 'manage_permissions', 'description' => 'Create, edit, and delete permissions', 'roles' => ['super_admin']],
            ['name' => 'manage_roles', 'description' => 'Manage user roles and access', 'roles' => ['super_admin', 'admin']],
        ];

        foreach ($permissions as $permission) {
            $roles = $permission['roles'];
            unset($permission['roles']);

            $perm = Permission::create($permission);

            foreach ($roles as $role) {
                DB::table('role_permission')->insert([
                    'role' => $role,
                    'permission_id' => $perm->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
