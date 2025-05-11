<?php

namespace App\Infrastructure\Services\Dashboard;

use App\Domain\Entities\DailyEntry;
use App\Domain\Entities\DiaryCard;
use App\Domain\Entities\EmotionRating;
use App\Domain\Entities\SkillUseRating;
use App\Domain\Entities\SubstanceUseRecord;
use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;
use App\Domain\Repositories\Interfaces\DiaryCardRepositoryInterface;
use App\Domain\Services\Interfaces\PermissionServiceInterface;
use Carbon\Carbon;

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
        
        // Load the organization relationship to ensure it's available
        $therapist = $user->therapist()->with('organization')->first();
        
        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
                'specialization' => $therapist->specialization,
                'organization' => $therapist->organization ? [
                    'id' => $therapist->organization->id,
                    'name' => $therapist->organization->name,
                    'status' => $therapist->organization->status,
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
        $clientIds = $this->clientRepository->findByTherapist($therapist->id)->pluck('id');
        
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
        $behaviorEntries = $this->clientRepository->getBehaviorEntriesByTherapist($therapist->id, $startDate);
        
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
        
        return [
            'emotionTrends' => $emotionTrends,
            'skillUsageTrends' => $skillUsageTrends,
            'behaviorTrends' => $behaviorTrends,
            'substanceUseTrends' => $substanceUseTrends,
        ];
    }
    
    /**
     * Get recent activity for the therapist's clients.
     */
    private function getRecentActivity(User $user): array
    {
        $therapist = $user->therapist;
        $clientIds = $this->clientRepository->findByTherapist($therapist->id)->pluck('id');
        
        // Get recent diary card entries (last 7 days)
        $recentDiaryCardEntries = DailyEntry::whereHas('diaryCard', function($query) use ($clientIds) {
                $query->whereIn('client_id', $clientIds);
            })
            ->with(['diaryCard.client.user', 'emotionRatings', 'urgeRatings', 'skillUseRatings'])
            ->orderBy('created_at', 'DESC')
            ->limit(15)
            ->get();
        
        // Get recent behavioral notes
        $recentBehavioralNotes = $this->clientRepository->getBehavioralNotesByTherapist($therapist->id)
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->get();
        
        // Get recent test results (UA tests and breathalyzer tests)
        $recentUATests = $this->clientRepository->getUATestsByTherapist($therapist->id)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get();
            
        $recentBreathalyzerTests = $this->clientRepository->getBreathalyzerTestsByTherapist($therapist->id)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get();
        
        return [
            'recentDiaryCardEntries' => $recentDiaryCardEntries,
            'recentBehavioralNotes' => $recentBehavioralNotes,
            'recentTestResults' => [
                'uaTests' => $recentUATests,
                'breathalyzerTests' => $recentBreathalyzerTests,
            ],
        ];
    }
    
    /**
     * Get upcoming appointments for the therapist.
     */
    private function getUpcomingAppointments(User $user): array
    {
        $therapist = $user->therapist;
        $now = Carbon::now();
        $today = $now->copy()->startOfDay();
        $tomorrow = $today->copy()->addDay();
        $nextWeek = $today->copy()->addWeek();
        
        // Get therapist's appointments from a calendar integration if available
        // For now, we'll use a simplified query for demonstration
        $todayAppointments = $this->clientRepository->getAppointmentsByTherapist(
            $therapist->id, 
            $today, 
            $tomorrow
        );
        
        $upcomingAppointments = $this->clientRepository->getAppointmentsByTherapist(
            $therapist->id, 
            $tomorrow, 
            $nextWeek
        );
        
        return [
            'todayAppointments' => $todayAppointments,
            'upcomingAppointments' => $upcomingAppointments,
        ];
    }
}
