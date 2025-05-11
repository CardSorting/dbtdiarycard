<?php

namespace App\Infrastructure\Services\Dashboard;

use App\Domain\Entities\DiaryCard;
use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;
use App\Domain\Repositories\Interfaces\DiaryCardRepositoryInterface;
use App\Domain\Repositories\Interfaces\OrganizationRepositoryInterface;
use App\Domain\Repositories\Interfaces\TherapistRepositoryInterface;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;
use App\Domain\Repositories\Interfaces\UserRepositoryInterface;
use App\Domain\Services\Interfaces\PermissionServiceInterface;
use Carbon\Carbon;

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
     * @var DiaryCardRepositoryInterface
     */
    private $diaryCardRepository;
    
    /**
     * AdminDashboardService constructor.
     */
    public function __construct(
        PermissionServiceInterface $permissionService,
        OrganizationRepositoryInterface $organizationRepository,
        TherapistRepositoryInterface $therapistRepository,
        ClientRepositoryInterface $clientRepository,
        UserRepositoryInterface $userRepository,
        DiaryCardRepositoryInterface $diaryCardRepository
    ) {
        parent::__construct($permissionService);
        $this->organizationRepository = $organizationRepository;
        $this->therapistRepository = $therapistRepository;
        $this->clientRepository = $clientRepository;
        $this->userRepository = $userRepository;
        $this->diaryCardRepository = $diaryCardRepository;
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
        // Get total diary cards count
        $totalDiaryCardsCreated = $this->diaryCardRepository->count();
        
        // Calculate actual completion rate
        $completedDiaryCards = $this->diaryCardRepository->count(['status' => 'completed']);
        $diaryCardCompletionRate = $totalDiaryCardsCreated > 0 ? 
            round($completedDiaryCards / $totalDiaryCardsCreated, 2) : 0;
        
        // Get diary card trends for last 6 months
        $startDate = Carbon::now()->subMonths(6)->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();
        
        $diaryCardTrends = [];
        $currentDate = $startDate->copy();
        
        // Generate monthly data points
        while ($currentDate <= $endDate) {
            $monthStart = $currentDate->copy()->startOfMonth();
            $monthEnd = $currentDate->copy()->endOfMonth();
            
            $monthlyCount = $this->diaryCardRepository->countBetweenDates($monthStart, $monthEnd);
            $monthlyCompletedCount = $this->diaryCardRepository->countBetweenDates(
                $monthStart, 
                $monthEnd, 
                ['status' => 'completed']
            );
            
            $monthKey = $currentDate->format('Y-m');
            $diaryCardTrends[$monthKey] = [
                'total' => $monthlyCount,
                'completed' => $monthlyCompletedCount,
                'completion_rate' => $monthlyCount > 0 ? 
                    round($monthlyCompletedCount / $monthlyCount, 2) : 0,
            ];
            
            $currentDate->addMonth();
        }
        
        return [
            'diaryCardCompletionRate' => $diaryCardCompletionRate,
            'totalDiaryCardsCreated' => $totalDiaryCardsCreated,
            'diaryCardTrends' => $diaryCardTrends,
        ];
    }
    
    /**
     * Get recent activity data.
     */
    private function getRecentActivity(): array
    {
        // Get recent organizations with their stats
        $recentOrganizations = $this->organizationRepository->findBy([], ['created_at' => 'DESC'], 5);
        foreach ($recentOrganizations as &$organization) {
            $organization->therapist_count = $this->therapistRepository->count(['organization_id' => $organization->id]);
            $organization->client_count = $this->clientRepository->count(['therapist.organization_id' => $organization->id]);
        }
        
        // Get recent therapists with more details
        $recentTherapists = $this->therapistRepository->findByWithRelations(
            [],
            ['user', 'organization'],
            ['created_at' => 'DESC'],
            5
        );
        
        // Get recent clients with more details
        $recentClients = $this->clientRepository->findByWithRelations(
            [],
            ['user', 'therapist.user', 'therapist.organization'],
            ['created_at' => 'DESC'],
            5
        );
        
        // Get recently active users (last login)
        $recentlyActiveUsers = $this->userRepository->findBy(
            ['last_login_at' => ['$ne' => null]],
            ['last_login_at' => 'DESC'],
            5
        );
        
        return [
            'recentOrganizations' => $recentOrganizations,
            'recentTherapists' => $recentTherapists,
            'recentClients' => $recentClients,
            'recentlyActiveUsers' => $recentlyActiveUsers,
        ];
    }
}
