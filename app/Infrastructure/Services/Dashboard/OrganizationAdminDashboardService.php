<?php

namespace App\Infrastructure\Services\Dashboard;

use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;
use App\Domain\Repositories\Interfaces\DiaryCardRepositoryInterface;
use App\Domain\Repositories\Interfaces\OrganizationRepositoryInterface;
use App\Domain\Repositories\Interfaces\TherapistRepositoryInterface;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;
use App\Domain\Services\Interfaces\PermissionServiceInterface;
use Carbon\Carbon;

class OrganizationAdminDashboardService extends AbstractDashboardService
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
     * @var DiaryCardRepositoryInterface
     */
    private $diaryCardRepository;
    
    /**
     * OrganizationAdminDashboardService constructor.
     */
    public function __construct(
        PermissionServiceInterface $permissionService,
        OrganizationRepositoryInterface $organizationRepository,
        TherapistRepositoryInterface $therapistRepository,
        ClientRepositoryInterface $clientRepository,
        DiaryCardRepositoryInterface $diaryCardRepository
    ) {
        parent::__construct($permissionService);
        $this->organizationRepository = $organizationRepository;
        $this->therapistRepository = $therapistRepository;
        $this->clientRepository = $clientRepository;
        $this->diaryCardRepository = $diaryCardRepository;
    }
    
    /**
     * Get dashboard data for an organization admin user.
     */
    public function getDashboardData(User $user): array
    {
        if (!$user->organizationAdmin) {
            return [
                'error' => 'User does not have an organization admin profile',
            ];
        }
        
        $organization = $user->organizationAdmin->organization;
        
        if (!$organization) {
            return [
                'error' => 'Organization admin is not associated with an organization',
            ];
        }
        
        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
            ],
            'organization' => [
                'id' => $organization->id,
                'name' => $organization->name,
                'status' => $organization->status,
                'contactEmail' => $organization->contact_email,
                'contactPhone' => $organization->contact_phone,
            ],
            'therapistStats' => $this->getTherapistStats($organization->id),
            'clientStats' => $this->getClientStats($organization->id),
            'clinicalMetrics' => $this->getClinicalMetrics($organization->id),
            'recentActivity' => $this->getRecentActivity($organization->id),
            'permissions' => $this->permissionService->getUserPermissions($user),
        ];
    }
    
    /**
     * Get the role supported by this dashboard service.
     */
    protected function getSupportedRole(): UserRole
    {
        return UserRole::OrganizationAdmin;
    }
    
    /**
     * Get therapist statistics for the organization.
     */
    private function getTherapistStats(string $organizationId): array
    {
        return [
            'totalTherapists' => $this->therapistRepository->countByOrganization($organizationId),
            'activeTherapists' => $this->therapistRepository->countByOrganizationAndStatus($organizationId, 'active'),
            'therapistsBySpecialization' => $this->therapistRepository->countByOrganizationGroupedBySpecialization($organizationId),
            'recentTherapists' => $this->therapistRepository->findByOrganization($organizationId, ['created_at' => 'DESC'], 5),
        ];
    }
    
    /**
     * Get client statistics for the organization.
     */
    private function getClientStats(string $organizationId): array
    {
        return [
            'totalClients' => $this->clientRepository->countByOrganization($organizationId),
            'activeClients' => $this->clientRepository->countByOrganizationAndStatus($organizationId, 'active'),
            'clientsByStage' => $this->clientRepository->countByOrganizationGroupedByStage($organizationId),
            'recentClients' => $this->clientRepository->findByOrganization($organizationId, ['created_at' => 'DESC'], 5),
        ];
    }
    
    /**
     * Get clinical metrics for the organization.
     */
    private function getClinicalMetrics(string $organizationId): array
    {
        // Get diary card completion rate for this organization
        $totalDiaryCards = $this->diaryCardRepository->countByOrganization($organizationId);
        $completedDiaryCards = $this->diaryCardRepository->countByOrganization($organizationId, ['status' => 'completed']);
        $diaryCardCompletionRate = $totalDiaryCards > 0 ? round($completedDiaryCards / $totalDiaryCards, 2) : 0;
        
        // Calculate therapist to client ratio
        $therapistCount = $this->therapistRepository->countByOrganization($organizationId);
        $clientCount = $this->clientRepository->countByOrganization($organizationId);
        $therapistClientRatio = $therapistCount > 0 ? round($clientCount / $therapistCount, 1) : 0;
        
        // Calculate average sessions per client
        $totalSessions = $this->clientRepository->countSessionsByOrganization($organizationId);
        $averageSessionsPerClient = $clientCount > 0 ? round($totalSessions / $clientCount, 1) : 0;
        
        // Get outcome metrics for clients in this organization
        $clientOutcomeMetrics = $this->getClientOutcomeMetrics($organizationId);
        
        return [
            'diaryCardCompletionRate' => $diaryCardCompletionRate,
            'therapistClientRatio' => $therapistClientRatio,
            'averageSessionsPerClient' => $averageSessionsPerClient,
            'clientOutcomeMetrics' => $clientOutcomeMetrics,
        ];
    }
    
    /**
     * Calculate client outcome metrics for the organization.
     */
    private function getClientOutcomeMetrics(string $organizationId): array
    {
        // Get the last 30 days of data
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();
        
        // Get emotion rating trends
        $emotionTrends = $this->clientRepository->getEmotionTrendsByOrganization(
            $organizationId, 
            $startDate, 
            $endDate
        );
        
        // Get skill usage trends
        $skillUsageTrends = $this->clientRepository->getSkillUsageTrendsByOrganization(
            $organizationId, 
            $startDate, 
            $endDate
        );
        
        // Get behavior trends
        $behaviorTrends = $this->clientRepository->getBehaviorTrendsByOrganization(
            $organizationId, 
            $startDate, 
            $endDate
        );
        
        // Get clients by stage
        $clientsByStage = $this->clientRepository->countByOrganizationGroupedByStage($organizationId);
        
        // Get stage progression data
        $stageProgressions = $this->clientRepository->getStageProgressionsByOrganization(
            $organizationId, 
            Carbon::now()->subMonths(3), 
            $endDate
        );
        
        return [
            'emotionTrends' => $emotionTrends,
            'skillUsageTrends' => $skillUsageTrends,
            'behaviorTrends' => $behaviorTrends,
            'clientsByStage' => $clientsByStage,
            'stageProgressions' => $stageProgressions,
        ];
    }
    
    /**
     * Get recent activity for the organization.
     */
    private function getRecentActivity(string $organizationId): array
    {
        // Get recent therapist assignments (therapists added to the organization)
        $recentTherapistAssignments = $this->therapistRepository->findByOrganizationWithRelations(
            $organizationId,
            ['user'],
            ['created_at' => 'DESC'],
            10
        );
        
        // Get recent client admissions (new clients added to therapists in this organization)
        $recentClientAdmissions = $this->clientRepository->findRecentByOrganization(
            $organizationId,
            ['user', 'therapist.user'],
            10
        );
        
        // Get recent clinical events (diary cards, sessions, etc.)
        $recentDiaryCards = $this->diaryCardRepository->findByOrganizationWithRelations(
            $organizationId,
            ['client.user', 'dailyEntries'],
            ['created_at' => 'DESC'],
            5
        );
        
        // Get recent behavioral notes
        $recentBehavioralNotes = $this->clientRepository->getRecentBehavioralNotesByOrganization(
            $organizationId,
            5
        );
        
        // Get recent test results
        $recentTestResults = $this->clientRepository->getRecentTestResultsByOrganization(
            $organizationId,
            5
        );
        
        return [
            'recentTherapistAssignments' => $recentTherapistAssignments,
            'recentClientAdmissions' => $recentClientAdmissions,
            'recentClinicalEvents' => [
                'diaryCards' => $recentDiaryCards,
                'behavioralNotes' => $recentBehavioralNotes,
                'testResults' => $recentTestResults,
            ],
        ];
    }
}
