<?php

namespace App\Infrastructure\Services\Dashboard;

use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;
use App\Domain\Services\Interfaces\DashboardServiceInterface;
use App\Domain\Services\Interfaces\PermissionServiceInterface;

abstract class AbstractDashboardService implements DashboardServiceInterface
{
    /**
     * @var PermissionServiceInterface
     */
    protected $permissionService;
    
    /**
     * AbstractDashboardService constructor.
     */
    public function __construct(PermissionServiceInterface $permissionService) 
    {
        $this->permissionService = $permissionService;
    }
    
    /**
     * Check if a user can access the dashboard.
     */
    public function canAccess(User $user): bool
    {
        return $user->role === $this->getSupportedRole();
    }
    
    /**
     * Get dashboard data for a user.
     */
    abstract public function getDashboardData(User $user): array;
    
    /**
     * Get the role supported by this dashboard service.
     */
    abstract protected function getSupportedRole(): UserRole;
}
