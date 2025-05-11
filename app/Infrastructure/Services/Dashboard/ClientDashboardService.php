<?php

namespace App\Infrastructure\Services\Dashboard;

use App\Domain\Entities\EmotionRating;
use App\Domain\Entities\SkillUseRating;
use App\Domain\Entities\SubstanceUseRecord;
use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;
use App\Domain\Repositories\Interfaces\DiaryCardRepositoryInterface;
use App\Domain\Services\Interfaces\PermissionServiceInterface;
use Carbon\Carbon;

class ClientDashboardService extends AbstractDashboardService
{
    /**
     * @var DiaryCardRepositoryInterface
     */
    private $diaryCardRepository;
    
    /**
     * @var ClientRepositoryInterface
     */
    private $clientRepository;
    
    /**
     * ClientDashboardService constructor.
     */
    public function __construct(
        PermissionServiceInterface $permissionService,
        DiaryCardRepositoryInterface $diaryCardRepository,
        ClientRepositoryInterface $clientRepository
    ) {
        parent::__construct($permissionService);
        $this->diaryCardRepository = $diaryCardRepository;
        $this->clientRepository = $clientRepository;
    }
    
    /**
     * Get dashboard data for a client user.
     */
    public function getDashboardData(User $user): array
    {
        if (!$user->client) {
            return [
                'error' => 'User does not have a client profile',
            ];
        }
        
        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
                'therapist' => $user->client->therapist ? [
                    'id' => $user->client->therapist->id,
                    'name' => $user->client->therapist->user->name,
                    'organization' => $user->client->therapist->organization ? [
                        'id' => $user->client->therapist->organization->id,
                        'name' => $user->client->therapist->organization->name,
                        'status' => $user->client->therapist->organization->status,
                    ] : null,
                ] : null,
                'stage' => $user->client->stage ? $user->client->stage->value : null,
            ],
            'diaryCardSummary' => $this->getDiaryCardSummary($user),
            'weeklyProgress' => $this->getWeeklyProgress($user),
            'emotionTrends' => $this->getEmotionTrends($user),
            'skillUsage' => $this->getSkillUsage($user),
            'targetBehaviors' => $this->getTargetBehaviors($user),
            'upcomingActions' => $this->getUpcomingActions($user),
            'permissions' => $this->permissionService->getUserPermissions($user),
        ];
    }
    
    /**
     * Get the role supported by this dashboard service.
     */
    protected function getSupportedRole(): UserRole
    {
        return UserRole::Client;
    }
    
    /**
     * Get diary card summary for the client.
     */
    private function getDiaryCardSummary(User $user): array
    {
        $client = $user->client;
        
        return [
            'totalDiaryCards' => $this->diaryCardRepository->countByClient($client->id),
            'completionRate' => $this->diaryCardRepository->getCompletionRateByClient($client->id),
            'currentDiaryCard' => $this->diaryCardRepository->findCurrentByClient($client->id),
            'streakDays' => $this->diaryCardRepository->getCompletionStreak($client->id),
        ];
    }
    
    /**
     * Get weekly progress for the client.
     */
    private function getWeeklyProgress(User $user): array
    {
        $client = $user->client;
        $now = Carbon::now();
        $startOfWeek = $now->copy()->startOfWeek();
        $endOfWeek = $now->copy()->endOfWeek();
        
        // Get the weekly summary for this week if it exists
        $weeklySummary = $client->weeklySummaries()
            ->whereBetween('week_start_date', [$startOfWeek, $endOfWeek])
            ->first();
        
        // Get diary cards for this week
        $diaryCardsThisWeek = $client->diaryCards()
            ->whereBetween('date', [$startOfWeek, $endOfWeek])
            ->get();
        
        // Calculate completion stats
        $completedDiaryCards = $diaryCardsThisWeek->where('is_completed', true);
        $completedDaysThisWeek = $completedDiaryCards->count();
        
        // Days elapsed this week (not counting future days)
        $daysElapsed = min(7, $now->diffInDays($startOfWeek) + 1);
        $missedDaysThisWeek = $daysElapsed - $completedDaysThisWeek;
        
        // Calculate how many diary cards were completed on time vs. late
        $completedOnTime = $completedDiaryCards->filter(function($diaryCard) {
            return $diaryCard->completed_at && 
                   $diaryCard->completed_at->diffInHours($diaryCard->date->endOfDay()) <= 24;
        })->count();
        
        $completedLate = $completedDaysThisWeek - $completedOnTime;
        
        return [
            'weeklySummary' => $weeklySummary,
            'completedDaysThisWeek' => $completedDaysThisWeek,
            'missedDaysThisWeek' => $missedDaysThisWeek,
            'completedOnTime' => $completedOnTime,
            'completedLate' => $completedLate,
            'weeklyCompletion' => $daysElapsed > 0 ? round(($completedDaysThisWeek / $daysElapsed) * 100) : 0,
        ];
    }
    
    /**
     * Get emotion trends for the client.
     */
    private function getEmotionTrends(User $user): array
    {
        $client = $user->client;
        $now = Carbon::now();
        $startDate = $now->copy()->subDays(30); // Last 30 days
        
        // Get all emotion ratings for this client in the last 30 days
        $emotionRatings = EmotionRating::whereHas('dailyEntry.diaryCard', function($query) use ($client) {
                $query->where('client_id', $client->id);
            })
            ->where('created_at', '>=', $startDate)
            ->with(['dailyEntry.diaryCard', 'emotionType'])
            ->get();
        
        // Group emotion ratings by emotion type and calculate averages
        $emotionAverages = $emotionRatings->groupBy('emotion_type')
            ->map(function($ratings) {
                return [
                    'type' => $ratings->first()->emotion_type->value,
                    'average' => round($ratings->avg('rating'), 1),
                    'count' => $ratings->count(),
                ];
            })
            ->sortByDesc('average')
            ->values()
            ->all();
        
        // Group emotion ratings by day and emotion type
        $emotionTrends = [];
        $emotionRatings->groupBy(function($rating) {
            return $rating->created_at->format('Y-m-d');
        })->each(function($dayRatings, $date) use (&$emotionTrends) {
            $emotionTrends[$date] = $dayRatings->groupBy('emotion_type')
                ->map(function($typeRatings) {
                    return round($typeRatings->avg('rating'), 1);
                });
        });
        
        // Get the highest emotional states recorded
        $highestEmotions = $emotionRatings->sortByDesc('rating')
            ->take(5)
            ->map(function($rating) {
                return [
                    'type' => $rating->emotion_type->value,
                    'rating' => $rating->rating,
                    'date' => $rating->created_at->format('Y-m-d'),
                    'notes' => $rating->notes,
                ];
            })
            ->values()
            ->all();
        
        return [
            'emotionAverages' => $emotionAverages,
            'emotionTrends' => $emotionTrends,
            'highestEmotions' => $highestEmotions,
        ];
    }
    
    /**
     * Get skill usage data for the client.
     */
    private function getSkillUsage(User $user): array
    {
        $client = $user->client;
        $now = Carbon::now();
        $startDate = $now->copy()->subDays(30); // Last 30 days
        
        // Get all skill usage ratings for this client in the last 30 days
        $skillRatings = SkillUseRating::whereHas('dailyEntry.diaryCard', function($query) use ($client) {
                $query->where('client_id', $client->id);
            })
            ->where('created_at', '>=', $startDate)
            ->with(['dailyEntry.diaryCard', 'skillCategory'])
            ->get();
        
        // Find most used skills
        $mostUsedSkills = $skillRatings->groupBy('skill_name')
            ->map(function($ratings, $skillName) {
                $totalUses = $ratings->sum('frequency');
                $avgEffectiveness = $ratings->avg('effectiveness');
                
                return [
                    'name' => $skillName,
                    'category' => $ratings->first()->skillCategory->value,
                    'totalUses' => $totalUses,
                    'avgEffectiveness' => round($avgEffectiveness, 1),
                ];
            })
            ->sortByDesc('totalUses')
            ->take(10)
            ->values()
            ->all();
        
        // Group skill usage by day
        $skillUsageByDay = [];
        $skillRatings->groupBy(function($rating) {
            return $rating->created_at->format('Y-m-d');
        })->each(function($dayRatings, $date) use (&$skillUsageByDay) {
            $skillUsageByDay[$date] = $dayRatings->groupBy('skill_category')
                ->map(function($categoryRatings) {
                    return [
                        'count' => $categoryRatings->count(),
                        'totalFrequency' => $categoryRatings->sum('frequency'),
                    ];
                });
        });
        
        // Calculate skill effectiveness by category
        $skillEffectiveness = $skillRatings->groupBy('skill_category')
            ->map(function($categoryRatings) {
                return [
                    'category' => $categoryRatings->first()->skillCategory->value,
                    'avgEffectiveness' => round($categoryRatings->avg('effectiveness'), 1),
                    'totalUses' => $categoryRatings->sum('frequency'),
                    'count' => $categoryRatings->count(),
                ];
            })
            ->sortByDesc('avgEffectiveness')
            ->values()
            ->all();
        
        return [
            'mostUsedSkills' => $mostUsedSkills,
            'skillUsageByDay' => $skillUsageByDay,
            'skillEffectiveness' => $skillEffectiveness,
        ];
    }
    
    /**
     * Get target behavior data for the client.
     */
    private function getTargetBehaviors(User $user): array
    {
        $client = $user->client;
        $now = Carbon::now();
        $startDate = $now->copy()->subDays(30); // Last 30 days
        
        // Get behavior entries
        $behaviorEntries = $client->behaviorEntries()
            ->where('created_at', '>=', $startDate)
            ->with('behaviorType')
            ->get();
        
        // Group behavior entries by day and type
        $targetBehaviorTrends = [];
        $behaviorEntries->groupBy(function($entry) {
            return $entry->created_at->format('Y-m-d');
        })->each(function($dayEntries, $date) use (&$targetBehaviorTrends) {
            $targetBehaviorTrends[$date] = $dayEntries->groupBy('behavior_type')
                ->map(function($typeEntries) {
                    return $typeEntries->count();
                });
        });
        
        // Get urge intensity data
        $urgeRatings = $client->diaryCards()
            ->where('date', '>=', $startDate)
            ->with(['dailyEntries.urgeRatings'])
            ->get()
            ->pluck('dailyEntries')
            ->flatten()
            ->pluck('urgeRatings')
            ->flatten();
        
        // Group urge ratings by day and type
        $urgeIntensity = [];
        $urgeRatings->groupBy(function($rating) {
            return $rating->created_at->format('Y-m-d');
        })->each(function($dayRatings, $date) use (&$urgeIntensity) {
            $urgeIntensity[$date] = $dayRatings->groupBy('urge_type')
                ->map(function($typeRatings) {
                    return round($typeRatings->avg('rating'), 1);
                });
        });
        
        // Get substance use records
        $substanceUseRecords = SubstanceUseRecord::whereHas('dailyEntry.diaryCard', function($query) use ($client) {
                $query->where('client_id', $client->id);
            })
            ->where('created_at', '>=', $startDate)
            ->with(['dailyEntry.diaryCard', 'substanceType'])
            ->get();
        
        // Group substance use by day and substance type
        $substanceUseTrends = [];
        $substanceUseRecords->groupBy(function($record) {
            return $record->created_at->format('Y-m-d');
        })->each(function($dayRecords, $date) use (&$substanceUseTrends) {
            $substanceUseTrends[$date] = $dayRecords->groupBy('substance_type')
                ->map(function($typeRecords) {
                    return [
                        'amount' => round($typeRecords->avg('amount'), 1),
                        'count' => $typeRecords->count(),
                    ];
                });
        });
        
        return [
            'targetBehaviorTrends' => $targetBehaviorTrends,
            'urgeIntensity' => $urgeIntensity,
            'substanceUseTrends' => $substanceUseTrends,
        ];
    }
    
    /**
     * Get upcoming actions for the client.
     */
    private function getUpcomingActions(User $user): array
    {
        $client = $user->client;
        $now = Carbon::now();
        
        // Get upcoming appointments
        $upcomingAppointments = $this->clientRepository->getUpcomingAppointments(
            $client->id,
            $now,
            $now->copy()->addDays(14)
        );
        
        // Get pending diary cards
        $pendingDiaryCards = $client->diaryCards()
            ->where('is_completed', false)
            ->where('date', '<=', $now)
            ->orderBy('date', 'DESC')
            ->get();
        
        // Get pending assignments from therapist
        $pendingAssignments = $this->clientRepository->getPendingAssignments($client->id);
        
        // Generate reminders based on pending items and upcoming deadlines
        $reminders = [];
        
        // Add reminder for missing diary cards
        if ($pendingDiaryCards->count() > 0) {
            $oldestPending = $pendingDiaryCards->last();
            $daysOverdue = $now->diffInDays($oldestPending->date);
            
            $reminders[] = [
                'type' => 'diary_card',
                'message' => "You have {$pendingDiaryCards->count()} incomplete diary cards. " .
                             "The oldest is {$daysOverdue} days overdue.",
                'priority' => $daysOverdue > 3 ? 'high' : 'medium',
            ];
        }
        
        // Add reminder for upcoming appointments
        if ($upcomingAppointments->count() > 0) {
            $nextAppointment = $upcomingAppointments->first();
            $daysUntil = $now->diffInDays($nextAppointment->start_time);
            
            $reminders[] = [
                'type' => 'appointment',
                'message' => "You have an appointment with " . 
                             "{$nextAppointment->therapist->user->name} in {$daysUntil} days.",
                'priority' => $daysUntil <= 1 ? 'high' : 'medium',
                'appointment' => $nextAppointment,
            ];
        }
        
        // Add reminder for pending assignments
        if ($pendingAssignments->count() > 0) {
            $reminders[] = [
                'type' => 'assignment',
                'message' => "You have {$pendingAssignments->count()} pending assignments from your therapist.",
                'priority' => 'medium',
            ];
        }
        
        return [
            'upcomingAppointments' => $upcomingAppointments,
            'pendingDiaryCards' => $pendingDiaryCards,
            'pendingAssignments' => $pendingAssignments,
            'reminders' => $reminders,
        ];
    }
}
