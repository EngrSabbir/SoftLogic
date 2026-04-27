<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Role;

class Permission extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_visible',
        'is_bad',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'is_bad' => 'boolean',
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permission');
    }
}
