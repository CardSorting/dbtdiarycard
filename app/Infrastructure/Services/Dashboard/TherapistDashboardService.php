<?php

namespace App\Infrastructure\Services\Dashboard;

use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;
use App\Domain\Repositories\Interfaces\DiaryCardRepositoryInterface;
use App\Domain\Services\Interfaces\PermissionServiceInterface;

class TherapistDashboardService extends AbstractDashboardService
{
    /**
     * @var ClientRepositoryInterface
     */
    private $clientRepository;
    
    /**
     * @var DiaryCardRepositoryInterface
     */
    private $diaryCardRepository;
    
    /**
     * TherapistDashboardService constructor.
     */
    public function __construct(
        PermissionServiceInterface $permissionService,
        ClientRepositoryInterface $clientRepository,
        DiaryCardRepositoryInterface $diaryCardRepository
    ) {
        parent::__construct($permissionService);
        $this->clientRepository = $clientRepository;
        $this->diaryCardRepository = $diaryCardRepository;
    }
    
    /**
     * Get dashboard data for a therapist user.
     */
    public function getDashboardData(User $user): array
    {
        if (!$user->therapist) {
            return [
                'error' => 'User does not have a therapist profile',
            ];
        }
        
        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
                'specialization' => $user->therapist->specialization,
                'organization' => $user->therapist->organization ? [
                    'id' => $user->therapist->organization->id,
                    'name' => $user->therapist->organization->name,
                ] : null,
            ],
            'clientStats' => $this->getClientStats($user),
            'diaryCardStats' => $this->getDiaryCardStats($user),
            'clinicalMetrics' => $this->getClinicalMetrics($user),
            'recentActivity' => $this->getRecentActivity($user),
            'upcomingAppointments' => $this->getUpcomingAppointments($user),
            'permissions' => $this->permissionService->getUserPermissions($user),
        ];
    }
    
    /**
     * Get the role supported by this dashboard service.
     */
    protected function getSupportedRole(): UserRole
    {
        return UserRole::Therapist;
    }
    
    /**
     * Get client statistics for the therapist.
     */
    private function getClientStats(User $user): array
    {
        $therapist = $user->therapist;
        $clients = $this->clientRepository->findByTherapist($therapist->id);
        $totalClients = count($clients);
        
        return [
            'totalClients' => $totalClients,
            'activeClients' => $this->clientRepository->countByTherapistAndStatus($therapist->id, 'active'),
            'recentClients' => $this->clientRepository->findByTherapist($therapist->id, ['created_at' => 'DESC'], 5),
            'clientsByStage' => $this->clientRepository->countByTherapistAndStage($therapist->id),
        ];
    }
    
    /**
     * Get diary card statistics for the therapist's clients.
     */
    private function getDiaryCardStats(User $user): array
    {
        $therapist = $user->therapist;
        
        return [
            'totalDiaryCards' => $this->diaryCardRepository->countByTherapist($therapist->id),
            'diaryCardCompletionRate' => $this->diaryCardRepository->getCompletionRateByTherapist($therapist->id),
            'recentDiaryCards' => $this->diaryCardRepository->findByTherapist($therapist->id, ['created_at' => 'DESC'], 5),
            'diaryCardsByClient' => $this->diaryCardRepository->countByTherapistGroupedByClient($therapist->id),
        ];
    }
    
    /**
     * Get clinical metrics for the therapist's clients.
     */
    private function getClinicalMetrics(User $user): array
    {
        $therapist = $user->therapist;
        
        return [
            'emotionTrends' => [], // Placeholder for actual emotion trend data
            'skillUsageTrends' => [], // Placeholder for actual skill usage trends
            'behaviorTrends' => [], // Placeholder for actual behavior trends
            'substanceUseTrends' => [], // Placeholder for actual substance use trends
        ];
    }
    
    /**
     * Get recent activity for the therapist's clients.
     */
    private function getRecentActivity(User $user): array
    {
        $therapist = $user->therapist;
        
        return [
            'recentDiaryCardEntries' => [], // Placeholder for actual recent entries
            'recentBehavioralNotes' => [], // Placeholder for actual recent notes
            'recentTestResults' => [], // Placeholder for actual recent test results
        ];
    }
    
    /**
     * Get upcoming appointments for the therapist.
     */
    private function getUpcomingAppointments(User $user): array
    {
        $therapist = $user->therapist;
        
        return [
            'todayAppointments' => [], // Placeholder for today's appointments
            'upcomingAppointments' => [], // Placeholder for upcoming appointments
        ];
    }
}
