<?php

namespace App\Domain\Services\Interfaces;

use App\Domain\Entities\User;
use App\Domain\Enums\Permission;

interface PermissionServiceInterface
{
    /**
     * Check if a user has the specified permission.
     */
    public function hasPermission(User $user, Permission $permission): bool;
    
    /**
     * Check if a user has any of the specified permissions.
     */
    public function hasAnyPermission(User $user, array $permissions): bool;
    
    /**
     * Check if a user has all of the specified permissions.
     */
    public function hasAllPermissions(User $user, array $permissions): bool;
    
    /**
     * Get all permissions for a user.
     */
    public function getUserPermissions(User $user): array;
    
    /**
     * Get the default permissions for a user role.
     */
    public function getDefaultPermissionsForRole(string $role): array;
}
