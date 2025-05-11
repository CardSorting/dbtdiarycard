<?php

namespace App\Domain\Services\Interfaces;

use App\Domain\Entities\User;

interface DashboardServiceInterface
{
    /**
     * Get dashboard data for a user.
     */
    public function getDashboardData(User $user): array;
    
    /**
     * Check if a user can access the dashboard.
     */
    public function canAccess(User $user): bool;
}
