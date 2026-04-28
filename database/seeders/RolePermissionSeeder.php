<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Permissions
        $permissions = [
            // Super Admin Only
            ['name' => 'Manage Super Admins', 'slug' => 'manage_super_admins', 'description' => 'Can create and manage Super Admin users'],
            ['name' => 'Manage Companies', 'slug' => 'manage_companies', 'description' => 'Can create, edit, and delete companies'],
            ['name' => 'Manage All Users', 'slug' => 'manage_all_users', 'description' => 'Can manage all users across all companies'],
            ['name' => 'Manage Roles', 'slug' => 'manage_roles', 'description' => 'Can create and manage roles'],

            // Admin Permissions
            ['name' => 'Manage Users', 'slug' => 'manage_users', 'description' => 'Can create and manage users in their company'],
            ['name' => 'Manage Employees', 'slug' => 'manage_employees', 'description' => 'Can create and manage employees'],
            ['name' => 'Manage Departments', 'slug' => 'manage_departments', 'description' => 'Can create and manage departments'],
            ['name' => 'Manage Designations', 'slug' => 'manage_designations', 'description' => 'Can create and manage designations'],
            ['name' => 'Manage Contracts', 'slug' => 'manage_contracts', 'description' => 'Can create and manage contracts'],
            ['name' => 'Manage Payroll', 'slug' => 'manage_payroll', 'description' => 'Can create and manage payroll'],

            // HR Admin Permissions
            ['name' => 'Manage Shifts', 'slug' => 'manage_shifts', 'description' => 'Can create and manage shifts'],
            ['name' => 'Manage Shift Assignments', 'slug' => 'manage_shift_assignments', 'description' => 'Can create and manage shift assignments'],
            ['name' => 'Manage Leave Types', 'slug' => 'manage_leave_types', 'description' => 'Can create and manage leave types'],
            ['name' => 'Manage Leave Requests', 'slug' => 'manage_leave_requests', 'description' => 'Can manage leave requests'],
            ['name' => 'Manage Leave Balances', 'slug' => 'manage_leave_balances', 'description' => 'Can manage leave balances'],

            // Employee Permissions
            ['name' => 'View Own Profile', 'slug' => 'view_own_profile', 'description' => 'Can view their own profile'],
            ['name' => 'View Leave Requests', 'slug' => 'view_leave_requests', 'description' => 'Can view their own leave requests'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['slug' => $permission['slug']],
                $permission
            );
        }

        // Create Roles
        $superAdminRole = Role::firstOrCreate(
            ['slug' => 'super_admin'],
            ['name' => 'Super Admin', 'description' => 'Full system access']
        );

        $adminRole = Role::firstOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin', 'description' => 'Company administrator']
        );

        $hrAdminRole = Role::firstOrCreate(
            ['slug' => 'hr_admin'],
            ['name' => 'HR Admin', 'description' => 'HR administrator']
        );

        $employeeRole = Role::firstOrCreate(
            ['slug' => 'employee'],
            ['name' => 'Employee', 'description' => 'Regular employee']
        );

        // Assign Permissions to Super Admin Role (all permissions)
        $superAdminPermissions = Permission::all()->pluck('id')->toArray();
        $superAdminRole->permissions()->sync($superAdminPermissions);

        // Assign Permissions to Admin Role
        $adminPermissions = Permission::whereIn('slug', [
            'manage_users',
            'manage_employees',
            'manage_departments',
            'manage_designations',
            'manage_contracts',
            'manage_payroll',
        ])->pluck('id')->toArray();
        $adminRole->permissions()->sync($adminPermissions);

        // Assign Permissions to HR Admin Role
        $hrAdminPermissions = Permission::whereIn('slug', [
            'manage_shifts',
            'manage_shift_assignments',
            'manage_leave_types',
            'manage_leave_requests',
            'manage_leave_balances',
        ])->pluck('id')->toArray();
        $hrAdminRole->permissions()->sync($hrAdminPermissions);

        // Assign Permissions to Employee Role
        $employeePermissions = Permission::whereIn('slug', [
            'view_own_profile',
            'view_leave_requests',
        ])->pluck('id')->toArray();
        $employeeRole->permissions()->sync($employeePermissions);

        echo "✅ Roles and Permissions created successfully!\n";
    }
}
