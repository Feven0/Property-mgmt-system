<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Permission\Models\Permission;

class Role extends SpatieRole
{
    /**
     * Get all permissions associated with the role.
     *
     * @return BelongsToMany
     */


     public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_has_permissions');
    }

    
    /**
     * Assign one or more permissions to the role.
     *
     * @param array|Permission|string ...$permissions
     * @return void
     */
    public function givePermissionTo(...$permissions): void
    {
        foreach ($permissions as $permission) {
            $this->permissions()->attach($permission);
        }
    }

    /**
     * Remove one or more permissions from the role.
     *
     * @param array|Permission|string $permissions
     * @return void
     */
    public function revokePermissionTo($permissions): void
    {
        if (is_array($permissions)) {
            foreach ($permissions as $permission) {
                $this->permissions()->detach($permission);
            }
        } else {
            $this->permissions()->detach($permissions);
        }
    }

    /**
     * Check if the role has a specific permission.
     *
     * @param string|Permission $permission
     * @param string|null $guardName
     * @return bool
     */
    public function hasPermissionTo($permission, string $guardName = null): bool
    {
        return $this->permissions()
            ->where('name', $permission)
            ->exists();
    }

    /**
     * Get all users associated with the role.
     *
     * @return BelongsToMany
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    protected $fillable = ['name'];

    
}
