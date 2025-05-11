<?php

namespace App\Infrastructure\Services\Dashboard;

use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;
use App\Domain\Repositories\Interfaces\OrganizationRepositoryInterface;
use App\Domain\Repositories\Interfaces\TherapistRepositoryInterface;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;
use App\Domain\Repositories\Interfaces\UserRepositoryInterface;
use App\Domain\Services\Interfaces\PermissionServiceInterface;

class AdminDashboardService extends AbstractDashboardService
{
    /**
     * @var OrganizationRepositoryInterface
     */
    private $organizationRepository;
    
    /**
     * @var TherapistRepositoryInterface
     */
    private $therapistRepository;
    
    /**
     * @var ClientRepositoryInterface
     */
    private $clientRepository;
    
    /**
     * @var UserRepositoryInterface
     */
    private $userRepository;
    
    /**
     * AdminDashboardService constructor.
     */
    public function __construct(
        PermissionServiceInterface $permissionService,
        OrganizationRepositoryInterface $organizationRepository,
        TherapistRepositoryInterface $therapistRepository,
        ClientRepositoryInterface $clientRepository,
        UserRepositoryInterface $userRepository
    ) {
        parent::__construct($permissionService);
        $this->organizationRepository = $organizationRepository;
        $this->therapistRepository = $therapistRepository;
        $this->clientRepository = $clientRepository;
        $this->userRepository = $userRepository;
    }
    
    /**
     * Get dashboard data for an admin user.
     */
    public function getDashboardData(User $user): array
    {
        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
            ],
            'systemStats' => $this->getSystemStats(),
            'organizationStats' => $this->getOrganizationStats(),
            'userStats' => $this->getUserStats(),
            'diaryCardStats' => $this->getDiaryCardStats(),
            'recentActivity' => $this->getRecentActivity(),
            'permissions' => $this->permissionService->getUserPermissions($user),
        ];
    }
    
    /**
     * Get the role supported by this dashboard service.
     */
    protected function getSupportedRole(): UserRole
    {
        return UserRole::Admin;
    }
    
    /**
     * Get system-wide statistics.
     */
    private function getSystemStats(): array
    {
        return [
            'activeUsersCount' => $this->userRepository->count(['status' => 'active']),
            'totalOrganizationsCount' => $this->organizationRepository->count(),
            'activeOrganizationsCount' => $this->organizationRepository->count(['status' => 'active']),
            'totalTherapistsCount' => $this->therapistRepository->count(),
            'totalClientsCount' => $this->clientRepository->count(),
        ];
    }
    
    /**
     * Get organization statistics.
     */
    private function getOrganizationStats(): array
    {
        $topOrganizations = $this->organizationRepository->findTopOrganizationsByClientCount(5);
        
        return [
            'topOrganizations' => $topOrganizations,
            'organizationGrowth' => $this->organizationRepository->getOrganizationGrowthByMonth(6),
        ];
    }
    
    /**
     * Get user statistics.
     */
    private function getUserStats(): array
    {
        return [
            'usersByRole' => $this->userRepository->countByRole(),
            'userGrowth' => $this->userRepository->getUserGrowthByMonth(6),
        ];
    }
    
    /**
     * Get diary card statistics.
     */
    private function getDiaryCardStats(): array
    {
        return [
            'diaryCardCompletionRate' => 0.75, // Placeholder for actual calculation
            'totalDiaryCardsCreated' => 1250,  // Placeholder for actual calculation
            'diaryCardTrends' => [],           // Placeholder for actual data
        ];
    }
    
    /**
     * Get recent activity data.
     */
    private function getRecentActivity(): array
    {
        return [
            'recentOrganizations' => $this->organizationRepository->findBy([], ['created_at' => 'DESC'], 5),
            'recentTherapists' => $this->therapistRepository->findBy([], ['created_at' => 'DESC'], 5),
            'recentClients' => $this->clientRepository->findBy([], ['created_at' => 'DESC'], 5),
        ];
    }
}
