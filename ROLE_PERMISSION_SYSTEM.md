# Role and Permission System Setup

## Overview
This system implements a complete **Role-Based Access Control (RBAC)** with permissions.

### Roles
1. **Super Admin** - Full system access, can manage everything including Super Admins
2. **Admin** - Can manage company resources (employees, departments, etc.)
3. **HR Admin** - Can manage shifts, leaves, and HR-related features
4. **Employee** - Can view own profile and leave requests

### Key Features
✅ Only Super Admin can create/manage other Super Admins
✅ Super Admin features are hidden from regular admins
✅ Users and Companies management is Super Admin only
✅ Company information is visible to Admin and HR Admin
✅ Permission-based access control

## Setup Instructions

### Step 1: Run Migrations
```bash
php artisan migrate
```

This will create:
- `roles` table
- `permissions` table
- `role_permission` pivot table
- `user_permission` pivot table

### Step 2: Run Seeder
```bash
php artisan db:seed --class=RolePermissionSeeder
```

This will create:
- 4 Default Roles (super_admin, admin, hr_admin, employee)
- 17 Permissions
- Assign permissions to roles

### Step 3: Assign Existing Users
If you have existing users, assign them proper roles:

```php
// In tinker or a command:
$superAdmin = User::where('email', 'super@example.com')->first();
$superAdmin->update(['role' => 'super_admin']);

$admin = User::where('email', 'admin@example.com')->first();
$admin->update(['role' => 'admin']);
```

## Permissions Reference

### Super Admin Only
- `manage_super_admins` - Create and manage Super Admin users
- `manage_companies` - Create, edit, delete companies
- `manage_all_users` - Manage all users across all companies
- `manage_roles` - Create and manage roles

### Admin Permissions
- `manage_users` - Create and manage users in their company
- `manage_employees` - Create and manage employees
- `manage_departments` - Create and manage departments
- `manage_designations` - Create and manage designations
- `manage_contracts` - Create and manage contracts
- `manage_payroll` - Create and manage payroll

### HR Admin Permissions
- `manage_shifts` - Create and manage shifts
- `manage_shift_assignments` - Create and manage shift assignments
- `manage_leave_types` - Create and manage leave types
- `manage_leave_requests` - Manage leave requests
- `manage_leave_balances` - Manage leave balances

### Employee Permissions
- `view_own_profile` - View their own profile
- `view_leave_requests` - View their own leave requests

## Security Features

1. **Authorization Middleware**
   - Routes are protected with `authorize.role:admin` middleware
   - Only authenticated and verified users can access protected routes

2. **Component-Level Authorization**
   - Livewire components check permissions in `mount()` method
   - Prevents unauthorized access to edit/create operations

3. **Frontend Visibility**
   - Sidebar items are conditionally displayed based on user role
   - Super Admin only features are completely hidden from regular admins

4. **Backend Validation**
   - Form validation includes role checking
   - Only Super Admin can create/promote Super Admins
   - Users are prevented from escalating their own privileges

## Usage Example

### Checking if User Has Permission
```php
// In controller or component
if (auth()->user()->hasPermission('manage_users')) {
    // Allow user management
}

// Super Admin check
if (auth()->user()->canCreateSuperAdmin()) {
    // Only Super Admins get here
}
```

### In Blade Templates
```blade
@if (auth()->user()->isSuperAdmin())
    <!-- Super Admin only content -->
@endif

@if (auth()->user()->hasPermission('manage_users'))
    <!-- User management content -->
@endif
```

## Testing the System

1. Create a Super Admin user
2. Try to create an Admin user
3. Log in as Admin and verify:
   - Cannot see "Users" or "Companies" in sidebar
   - Cannot access `/users` or `/companies` routes
   - Can see and access company-specific features

4. Log in as Super Admin and verify:
   - Can see all sections
   - Can create other Super Admins
   - Can manage all users and companies

## Troubleshooting

### Users can't see sidebar items
- Check if migrations have been run
- Verify user role is set correctly in database
- Clear cache: `php artisan cache:clear`

### "Unauthorized" errors
- Ensure user has correct role in `users` table
- Check middleware in `app/Http/Middleware/AuthorizeRole.php`
- Verify permission is assigned in `role_permission` table

### Seeder not creating roles
- Ensure database connection is correct
- Check `database/seeders/RolePermissionSeeder.php` exists
- Run: `php artisan db:seed --class=RolePermissionSeeder`
