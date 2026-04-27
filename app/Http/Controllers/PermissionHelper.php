<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

/**
 * Helper class for permission-related operations
 */
class PermissionHelper
{
    /**
     * Check if the authenticated user has a specific permission
     *
     * @param string $permissionName
     * @return bool
     */
    public static function has($permissionName)
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        return $user->hasPermission($permissionName);
    }

    /**
     * Check if the authenticated user can create users
     *
     * @return bool
     */
    public static function canCreateUsers()
    {
        return self::has('create_users');
    }

    /**
     * Check if the authenticated user can edit users
     *
     * @return bool
     */
    public static function canEditUsers()
    {
        return self::has('edit_users');
    }

    /**
     * Check if the authenticated user can delete users
     *
     * @return bool
     */
    public static function canDeleteUsers()
    {
        return self::has('delete_users');
    }

    /**
     * Check if the authenticated user can view users
     *
     * @return bool
     */
    public static function canViewUsers()
    {
        return self::has('view_users');
    }

    /**
     * Check if the authenticated user can create employees
     *
     * @return bool
     */
    public static function canCreateEmployees()
    {
        return self::has('create_employees');
    }

    /**
     * Check if the authenticated user can edit employees
     *
     * @return bool
     */
    public static function canEditEmployees()
    {
        return self::has('edit_employees');
    }

    /**
     * Check if the authenticated user can delete employees
     *
     * @return bool
     */
    public static function canDeleteEmployees()
    {
        return self::has('delete_employees');
    }

    /**
     * Check if the authenticated user can view employees
     *
     * @return bool
     */
    public static function canViewEmployees()
    {
        return self::has('view_employees');
    }

    /**
     * Check if the authenticated user can manage permissions
     *
     * @return bool
     */
    public static function canManagePermissions()
    {
        return self::has('manage_permissions');
    }

    /**
     * Check if the authenticated user can manage roles
     *
     * @return bool
     */
    public static function canManageRoles()
    {
        return self::has('manage_roles');
    }

    /**
     * Check if a permission is marked as bad
     *
     * @param string $permissionName
     * @return bool
     */
    public static function isBad($permissionName)
    {
        $perm = \App\Models\Permission::where('name', $permissionName)->first();
        if (! $perm) return false;
        return (bool) $perm->is_bad;
    }

    /**
     * Check if a permission is marked as bad/dangerous
     *
     * @param string $permissionName
     * @return bool
     */
    public static function isBadPermission($permissionName)
    {
        return \App\Models\Permission::where('name', $permissionName)
            ->where('is_bad', true)
            ->exists();
    }
}
