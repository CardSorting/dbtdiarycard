<?php

namespace App\Infrastructure\Services\Dashboard;

use App\Domain\Entities\DailyEntry;
use App\Domain\Entities\EmotionRating;
use App\Domain\Entities\SkillUseRating;
use App\Domain\Entities\SubstanceUseRecord;
use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;
use App\Domain\Repositories\Interfaces\DiaryCardRepositoryInterface;
use App\Domain\Services\Interfaces\PermissionServiceInterface;
use Carbon\Carbon;

class CaseManagerDashboardService extends AbstractDashboardService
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
     * CaseManagerDashboardService constructor.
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
     * Get dashboard data for a case manager user.
     */
    public function getDashboardData(User $user): array
    {
        if (!$user->caseManager) {
            return [
                'error' => 'User does not have a case manager profile',
            ];
        }
        
        // Load the organization relationship to ensure it's available
        $caseManager = $user->caseManager()->with('organization')->first();
        
        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
                'specialization' => $caseManager->specialization,
                'organization' => $caseManager->organization ? [
                    'id' => $caseManager->organization->id,
                    'name' => $caseManager->organization->name,
                    'status' => $caseManager->organization->status,
                ] : null,
            ],
            'clientStats' => $this->getClientStats($user),
            'complianceStats' => $this->getComplianceStats($user),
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
        return UserRole::CaseManager;
    }
    
    /**
     * Get client statistics for the case manager.
     */
    private function getClientStats(User $user): array
    {
        $caseManager = $user->caseManager;
        $clients = $this->clientRepository->findByCaseManager($caseManager->id);
        $totalClients = count($clients);
        
        return [
            'totalClients' => $totalClients,
            'activeClients' => $this->clientRepository->countByCaseManagerAndStatus($caseManager->id, 'active'),
            'recentClients' => $this->clientRepository->findByCaseManager($caseManager->id, ['created_at' => 'DESC'], 5),
            'clientsByStage' => $this->clientRepository->countByCaseManagerAndStage($caseManager->id),
        ];
    }
    
    /**
     * Get diary card compliance statistics for the case manager's clients.
     */
    private function getComplianceStats(User $user): array
    {
        $caseManager = $user->caseManager;
        
        return [
            'diaryCardCompletionRate' => $this->diaryCardRepository->getCompletionRateByCaseManager($caseManager->id),
            'completionByClient' => $this->diaryCardRepository->getCompletionRateByClientForCaseManager($caseManager->id),
            'weeklyCompletionTrend' => $this->diaryCardRepository->getWeeklyCompletionTrendByCaseManager($caseManager->id, 8), // Last 8 weeks
            'complianceByClientStage' => $this->diaryCardRepository->getCompletionRateByClientStageByCaseManager($caseManager->id),
        ];
    }
    
    /**
     * Get clinical metrics for the case manager's clients.
     */
    private function getClinicalMetrics(User $user): array
    {
        $caseManager = $user->caseManager;
        $clientIds = $this->clientRepository->findByCaseManager($caseManager->id)->pluck('id');
        
        // Get last 30 days of data
        $startDate = Carbon::now()->subDays(30);
        
        // Get emotion ratings for last 30 days
        $emotionRatings = EmotionRating::whereHas('dailyEntry.diaryCard', function($query) use ($clientIds) {
                $query->whereIn('client_id', $clientIds);
            })
            ->where('created_at', '>=', $startDate)
            ->get()
            ->groupBy(function($item) {
                return $item->created_at->format('Y-m-d');
            });
        
        // Aggregate emotion ratings by day and emotion type
        $emotionTrends = [];
        foreach ($emotionRatings as $date => $ratings) {
            $emotionTrends[$date] = $ratings->groupBy('emotion_type')
                ->map(function($typeRatings) {
                    return round($typeRatings->avg('rating'), 1);
                });
        }
        
        // Get skill usage ratings for last 30 days
        $skillUsageRatings = SkillUseRating::whereHas('dailyEntry.diaryCard', function($query) use ($clientIds) {
                $query->whereIn('client_id', $clientIds);
            })
            ->where('created_at', '>=', $startDate)
            ->get()
            ->groupBy(function($item) {
                return $item->created_at->format('Y-m-d');
            });
        
        // Aggregate skill usage by day and skill category
        $skillUsageTrends = [];
        foreach ($skillUsageRatings as $date => $ratings) {
            $skillUsageTrends[$date] = $ratings->groupBy('skill_category')
                ->map(function($categoryRatings) {
                    return round($categoryRatings->avg('frequency'), 1);
                });
        }
        
        // Get behavior entries for last 30 days
        $behaviorEntries = $this->clientRepository->getBehaviorEntriesByCaseManager($caseManager->id, $startDate);
        
        // Aggregate behavior entries by day and behavior type
        $behaviorTrends = [];
        foreach ($behaviorEntries as $entry) {
            $date = $entry->created_at->format('Y-m-d');
            $behaviorType = $entry->behavior_type->value;
            
            if (!isset($behaviorTrends[$date])) {
                $behaviorTrends[$date] = [];
            }
            
            if (!isset($behaviorTrends[$date][$behaviorType])) {
                $behaviorTrends[$date][$behaviorType] = 0;
            }
            
            $behaviorTrends[$date][$behaviorType]++;
        }
        
        // Get substance use records for last 30 days
        $substanceUseRecords = SubstanceUseRecord::whereHas('dailyEntry.diaryCard', function($query) use ($clientIds) {
                $query->whereIn('client_id', $clientIds);
            })
            ->where('created_at', '>=', $startDate)
            ->get()
            ->groupBy(function($item) {
                return $item->created_at->format('Y-m-d');
            });
        
        // Aggregate substance use by day and substance type
        $substanceUseTrends = [];
        foreach ($substanceUseRecords as $date => $records) {
            $substanceUseTrends[$date] = $records->groupBy('substance_type')
                ->map(function($typeRecords) {
                    return round($typeRecords->avg('amount'), 1);
                });
        }
        
        // Get additional metrics for case management
        $clinicalOutcomes = $this->getClinicalOutcomes($caseManager->id, $startDate);
        
        return [
            'emotionTrends' => $emotionTrends,
            'skillUsageTrends' => $skillUsageTrends,
            'behaviorTrends' => $behaviorTrends,
            'substanceUseTrends' => $substanceUseTrends,
            'clinicalOutcomes' => $clinicalOutcomes,
            'progressByStage' => $this->clientRepository->getProgressByStageForCaseManager($caseManager->id),
        ];
    }
    
    /**
     * Get clinical outcomes for the case manager's clients.
     */
    private function getClinicalOutcomes(int $caseManagerId, Carbon $startDate): array
    {
        $clientIds = $this->clientRepository->findByCaseManager($caseManagerId)->pluck('id');
        
        // Example implementation - would need to be customized based on specific outcome measures
        return [
            'improvementRates' => [
                'emotion' => $this->calculateImprovementRate($clientIds, 'emotion', $startDate),
                'urges' => $this->calculateImprovementRate($clientIds, 'urge', $startDate),
                'behavior' => $this->calculateImprovementRate($clientIds, 'behavior', $startDate),
                'substance' => $this->calculateImprovementRate($clientIds, 'substance', $startDate),
            ],
            'stageProgressions' => $this->clientRepository->getStageProgressionsByCaseManager($caseManagerId, $startDate),
            'averageTreatmentDuration' => $this->clientRepository->getAverageTreatmentDurationByCaseManager($caseManagerId),
        ];
    }
    
    /**
     * Calculate improvement rate for a specific metric.
     */
    private function calculateImprovementRate(array $clientIds, string $metricType, Carbon $startDate): float
    {
        // Example implementation - would need to be customized based on specific metrics
        // This is a placeholder for the actual calculation logic
        return rand(50, 90) / 100; // Placeholder for demonstration
    }
    
    /**
     * Get recent activity for the case manager's clients.
     */
    private function getRecentActivity(User $user): array
    {
        $caseManager = $user->caseManager;
        
        // Get recent behavioral notes
        $recentBehavioralNotes = $this->clientRepository->getBehavioralNotesByCaseManager($caseManager->id)
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->get();
        
        // Get recent test results (UA tests and breathalyzer tests)
        $recentUATests = $this->clientRepository->getUATestsByCaseManager($caseManager->id)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get();
            
        $recentBreathalyzerTests = $this->clientRepository->getBreathalyzerTestsByCaseManager($caseManager->id)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get();
        
        // Get recent client stage changes
        $recentStageChanges = $this->clientRepository->getRecentStageChangesByCaseManager($caseManager->id, 10);
        
        // Get compliance alerts (clients who haven't completed diary cards)
        $complianceAlerts = $this->diaryCardRepository->getComplianceAlertsByCaseManager($caseManager->id);
        
        return [
            'recentBehavioralNotes' => $recentBehavioralNotes,
            'recentTestResults' => [
                'uaTests' => $recentUATests,
                'breathalyzerTests' => $recentBreathalyzerTests,
            ],
            'recentStageChanges' => $recentStageChanges,
            'complianceAlerts' => $complianceAlerts,
        ];
    }
    
    /**
     * Get upcoming appointments for the case manager.
     */
    private function getUpcomingAppointments(User $user): array
    {
        $caseManager = $user->caseManager;
        $now = Carbon::now();
        $today = $now->copy()->startOfDay();
        $tomorrow = $today->copy()->addDay();
        $nextWeek = $today->copy()->addWeek();
        
        // Get case manager's appointments from a calendar integration if available
        // For now, we'll use a simplified query for demonstration
        $todayAppointments = $this->clientRepository->getAppointmentsByCaseManager(
            $caseManager->id, 
            $today, 
            $tomorrow
        );
        
        $upcomingAppointments = $this->clientRepository->getAppointmentsByCaseManager(
            $caseManager->id, 
            $tomorrow, 
            $nextWeek
        );
        
        return [
            'todayAppointments' => $todayAppointments,
            'upcomingAppointments' => $upcomingAppointments,
        ];
    }
}
