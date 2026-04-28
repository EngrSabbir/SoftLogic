<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function companies()
    {
        return $this->belongsToMany(Company::class,'company_user');
    }

    public function employee()
    {
        return $this->hasOne(Employee::class, 'email', 'email');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'user_permission');
    }

    public function hasPermission($permissionSlug): bool
    {
        // Super admins always have permission
        if ($this->isSuperAdmin()) {
            return true;
        }

        // Check direct user permissions
        return $this->permissions()->where('slug', $permissionSlug)->exists();
    }

    public function canCreateSuperAdmin(): bool
    {
        return $this->isSuperAdmin();
    }

    public function canManageUsers(): bool
    {
        return $this->isSuperAdmin() || $this->hasPermission('manage_users');
    }

    public function canManageCompanies(): bool
    {
        return $this->isSuperAdmin();
    }

    public function canManageRoles(): bool
    {
        return $this->isSuperAdmin();
    }

    public function getRoleLabel(): string
    {
        return match($this->role) {
            'super_admin' => 'Super Admin',
            'admin' => 'Admin',
            'hr_admin' => 'HR Admin',
            'employee' => 'Employee',
            default => 'Unknown',
        };
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'admin']);
    }

    public function isHrAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'admin', 'hr_admin']);
    }

    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    public function hasAccess($permission): bool
    {
        return match($this->role) {
            'super_admin' => true,
            'admin' => in_array($permission, ['admin', 'hr_admin', 'employee']),
            'hr_admin' => in_array($permission, ['hr_admin', 'employee']),
            'employee' => $permission === 'employee',
            default => false,
        };
    }
}
