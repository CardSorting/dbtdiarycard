<?php

namespace App\Infrastructure\Services\Dashboard;

use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;
use App\Domain\Services\Interfaces\DashboardServiceInterface;
use Illuminate\Contracts\Container\Container;
use RuntimeException;

class DashboardServiceFactory
{
    /**
     * @var Container
     */
    protected $container;
    
    /**
     * @var array
     */
    protected $services = [
        UserRole::Admin->value => AdminDashboardService::class,
        UserRole::Enterprise->value => EnterpriseDashboardService::class,
        UserRole::OrganizationAdmin->value => OrganizationAdminDashboardService::class,
        UserRole::Therapist->value => TherapistDashboardService::class,
        UserRole::CaseManager->value => CaseManagerDashboardService::class,
        UserRole::PeerMentor->value => PeerMentorDashboardService::class,
        UserRole::Client->value => ClientDashboardService::class,
    ];
    
    /**
     * DashboardServiceFactory constructor.
     */
    public function __construct(Container $container)
    {
        $this->container = $container;
    }
    
    /**
     * Create a dashboard service for the given user role.
     */
    public function createForRole(UserRole $role): DashboardServiceInterface
    {
        if (!isset($this->services[$role->value])) {
            throw new RuntimeException("No dashboard service defined for role: {$role->value}");
        }
        
        $serviceClass = $this->services[$role->value];
        
        return $this->container->make($serviceClass);
    }
    
    /**
     * Create a dashboard service for the given user.
     */
    public function createForUser(User $user): DashboardServiceInterface
    {
        if (!$user->role) {
            throw new RuntimeException("User does not have a role assigned");
        }
        
        return $this->createForRole($user->role);
    }
    
    /**
     * Get the dashboard service classes.
     */
    public function getServiceClasses(): array
    {
        return $this->services;
    }
}
