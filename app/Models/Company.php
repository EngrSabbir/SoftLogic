<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{

    // Mass assignable attributes
    protected $fillable = [
        'name',
        'email',
        'logo',
        'website',
        'is_active',
    ];
        // The users that belong to the company
    public function users()
    {
        return $this->belongsToMany(User::class, 'company_user');
    }
        // Company initials for UI badges
    public function getInitialsAttribute(): string
    {
        return collect(explode(' ', $this->name))
            ->map(fn ($part) => mb_substr($part, 0, 1))
            ->take(2)
            ->implode('');
    }
        // get the departments of the company
    public function departments()
    {
        return $this->hasMany(Department::class);
    }
        // get the designations of the company through departments
    public function designations()
    {
        return $this->throughDepartment()->hasDesignations();
    }
        // get the get logo url attribute
    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('storage/logos/' . $this->logo) : asset('images/default-logo.png');
    }
}
