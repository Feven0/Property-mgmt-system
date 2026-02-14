<?php

namespace App\Models; // Adjust this namespace according to your folder structure

use Illuminate\Database\Eloquent\Model;

class Permissions extends Model // Change to singular
{
    protected $fillable = ['name'];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_has_permissions'); // Ensure this pivot table exists
    }
}
