<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Entities\Client;
use App\Domain\Entities\DiaryCard;
use App\Domain\Repositories\Interfaces\DiaryCardRepositoryInterface;
use Illuminate\Support\Facades\DB;

class DiaryCardRepository extends BaseRepository implements DiaryCardRepositoryInterface
{
    /**
     * DiaryCardRepository constructor.
     * 
     * @param DiaryCard $model
     */
    public function __construct(DiaryCard $model)
    {
        parent::__construct($model);
    }
    
    /**
     * Count diary cards by case manager ID.
     */
    public function countByCaseManager(int $caseManagerId): int
    {
        return $this->model->whereHas('client', function ($query) use ($caseManagerId) {
            $query->where('case_manager_id', $caseManagerId);
        })->count();
    }
    
    /**
     * Get diary card completion rate by case manager ID.
     */
    public function getCompletionRateByCaseManager(int $caseManagerId): float
    {
        $totalCards = $this->countByCaseManager($caseManagerId);
        
        if ($totalCards === 0) {
            return 0;
        }
        
        $completedCards = $this->model->whereHas('client', function ($query) use ($caseManagerId) {
            $query->where('case_manager_id', $caseManagerId);
        })->where('is_completed', true)->count();
        
        return $completedCards / $totalCards;
    }
    
    /**
     * Find diary cards by a case manager ID.
     */
    public function findByCaseManager(int $caseManagerId, array $orderBy = [], int $limit = null)
    {
        $query = $this->model->whereHas('client', function ($query) use ($caseManagerId) {
            $query->where('case_manager_id', $caseManagerId);
        });
        
        // Apply order by
        foreach ($orderBy as $column => $direction) {
            $query->orderBy($column, $direction);
        }
        
        // Apply limit
        if ($limit) {
            $query->limit($limit);
        }
        
        return $query->get();
    }
    
    /**
     * Get completion rate by client for a case manager.
     */
    public function getCompletionRateByClientForCaseManager(int $caseManagerId): array
    {
        $result = [];
        
        // Get all clients for this case manager
        $clients = \App\Domain\Entities\Client::where('case_manager_id', $caseManagerId)->get();
        
        foreach ($clients as $client) {
            $totalCards = $this->model->where('client_id', $client->id)->count();
            $completedCards = $this->model->where('client_id', $client->id)
                ->where('is_completed', true)
                ->count();
            
            $rate = $totalCards > 0 ? $completedCards / $totalCards : 0;
            
            $result[] = [
                'client_id' => $client->id,
                'client_name' => $client->user->name,
                'completion_rate' => $rate,
                'total_cards' => $totalCards,
                'completed_cards' => $completedCards
            ];
        }
        
        return $result;
    }
    
    /**
     * Get weekly completion trend by case manager.
     */
    public function getWeeklyCompletionTrendByCaseManager(int $caseManagerId, int $weeks): array
    {
        $result = [];
        $now = \Carbon\Carbon::now();
        
        // Calculate completion rate for each of the past N weeks
        for ($i = 0; $i < $weeks; $i++) {
            $weekStart = $now->copy()->subWeeks($i)->startOfWeek();
            $weekEnd = $weekStart->copy()->endOfWeek();
            
            $totalCards = $this->model->whereHas('client', function ($query) use ($caseManagerId) {
                $query->where('case_manager_id', $caseManagerId);
            })
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->count();
            
            $completedCards = $this->model->whereHas('client', function ($query) use ($caseManagerId) {
                $query->where('case_manager_id', $caseManagerId);
            })
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->where('is_completed', true)
            ->count();
            
            $rate = $totalCards > 0 ? $completedCards / $totalCards : 0;
            
            $result[] = [
                'week' => $weekStart->format('Y-m-d'),
                'completion_rate' => $rate,
                'total_cards' => $totalCards,
                'completed_cards' => $completedCards
            ];
        }
        
        return $result;
    }
    
    /**
     * Get completion rate by client stage for a case manager.
     */
    public function getCompletionRateByClientStageByCaseManager(int $caseManagerId): array
    {
        $result = [];
        
        // Get all clients for this case manager, grouped by stage
        $clientsByStage = \App\Domain\Entities\Client::where('case_manager_id', $caseManagerId)
            ->get()
            ->groupBy('stage');
        
        foreach ($clientsByStage as $stage => $clients) {
            $clientIds = $clients->pluck('id')->toArray();
            
            $totalCards = $this->model->whereIn('client_id', $clientIds)->count();
            $completedCards = $this->model->whereIn('client_id', $clientIds)
                ->where('is_completed', true)
                ->count();
            
            $rate = $totalCards > 0 ? $completedCards / $totalCards : 0;
            
            $result[$stage] = [
                'completion_rate' => $rate,
                'client_count' => count($clients),
                'total_cards' => $totalCards,
                'completed_cards' => $completedCards
            ];
        }
        
        return $result;
    }
    
    /**
     * Get compliance alerts by case manager.
     */
    public function getComplianceAlertsByCaseManager(int $caseManagerId): array
    {
        $alerts = [];
        $now = \Carbon\Carbon::now();
        
        // Get clients who haven't completed a diary card in the last 7 days
        $clients = \App\Domain\Entities\Client::where('case_manager_id', $caseManagerId)
            ->where('status', 'active')
            ->get();
        
        foreach ($clients as $client) {
            $lastEntry = $this->model->where('client_id', $client->id)
                ->orderBy('created_at', 'desc')
                ->first();
            
            if (!$lastEntry || $now->diffInDays($lastEntry->created_at) > 7) {
                $daysSinceLastEntry = $lastEntry ? $now->diffInDays($lastEntry->created_at) : null;
                
                $alerts[] = [
                    'client_id' => $client->id,
                    'client_name' => $client->user->name,
                    'days_since_last_entry' => $daysSinceLastEntry ?? 'No entries',
                    'stage' => $client->stage,
                    'alert_level' => $daysSinceLastEntry > 14 ? 'high' : 'medium'
                ];
            }
        }
        
        return $alerts;
    }

    /**
     * @inheritdoc
     */
    public function findByClientAndWeek(string $clientId, string $weekStartDate): ?DiaryCard
    {
        return $this->model->where('client_id', $clientId)
            ->where('week_start_date', $weekStartDate)
            ->first();
    }

    /**
     * @inheritdoc
     */
    public function findByClientId(string $clientId)
    {
        return $this->model->where('client_id', $clientId)
            ->orderBy('week_start_date', 'desc')
            ->get();
    }

    /**
     * @inheritdoc
     */
    public function createForClient(Client $client, array $data): DiaryCard
    {
        $data['client_id'] = $client->id;
        
        return $this->create($data);
    }

    /**
     * @inheritdoc
     */
    public function findWithAllRelations(string $id): ?DiaryCard
    {
        return $this->model->with([
            'client.user',
            'client.therapist.user',
            'dailyEntries.emotionRatings',
            'dailyEntries.urgeRatings',
            'dailyEntries.actionRecords',
            'dailyEntries.substanceUseRecords',
            'behaviorEntries',
            'skillUseRatings',
            'weeklySummary'
        ])->find($id);
    }

    /**
     * @inheritdoc
     */
    public function findWithDailyEntries(string $id): ?DiaryCard
    {
        return $this->model->with('dailyEntries')->find($id);
    }

    /**
     * @inheritdoc
     */
    public function findHighRiskCards()
    {
        // Get diary cards that have high urge ratings or self-harm/suicide actions
        return $this->model->with([
            'client.user',
            'client.therapist.user',
            'dailyEntries.urgeRatings' => function ($query) {
                $query->where('rating', '>=', 4);
            },
            'dailyEntries.actionRecords' => function ($query) {
                $query->where('action_type', 'self_harm')
                    ->orWhere('action_type', 'suicide_attempt')
                    ->where('occurred', true);
            }
        ])
        ->whereHas('dailyEntries.urgeRatings', function ($query) {
            $query->where('rating', '>=', 4);
        })
        ->orWhereHas('dailyEntries.actionRecords', function ($query) {
            $query->where('action_type', 'self_harm')
                ->orWhere('action_type', 'suicide_attempt')
                ->where('occurred', true);
        })
        ->orderBy('week_start_date', 'desc')
        ->get();
    }

    /**
     * @inheritdoc
     */
    public function getClientTrends(string $clientId, int $limit = 4)
    {
        $diaryCards = $this->model->where('client_id', $clientId)
            ->with([
                'dailyEntries.emotionRatings',
                'dailyEntries.urgeRatings',
                'dailyEntries.actionRecords',
                'skillUseRatings'
            ])
            ->orderBy('week_start_date', 'desc')
            ->limit($limit)
            ->get();

        // Process the data to extract trends
        $emotionTrends = [];
        $urgeTrends = [];
        $actionTrends = [];
        $skillUseTrends = [];

        foreach ($diaryCards as $diaryCard) {
            // Extract week data for trends
            $weekData = $this->extractWeekData($diaryCard);
            
            // Add to the trends arrays
            $emotionTrends[] = $weekData['emotions'];
            $urgeTrends[] = $weekData['urges'];
            $actionTrends[] = $weekData['actions'];
            $skillUseTrends[] = $weekData['skillUse'];
        }

        return [
            'emotionTrends' => $emotionTrends,
            'urgeTrends' => $urgeTrends,
            'actionTrends' => $actionTrends,
            'skillUseTrends' => $skillUseTrends,
            'weeks' => $diaryCards->pluck('week_start_date')
        ];
    }

    /**
     * Extract week data from a diary card for trend analysis.
     * 
     * @param DiaryCard $diaryCard
     * @return array
     */
    private function extractWeekData(DiaryCard $diaryCard): array
    {
        $emotions = [];
        $urges = [];
        $actions = [];
        $skillUse = [];

        // Calculate average emotion ratings for the week
        $emotionRatings = $diaryCard->dailyEntries->flatMap(function ($entry) {
            return $entry->emotionRatings;
        })->groupBy('emotion_type');

        foreach ($emotionRatings as $type => $ratings) {
            $emotions[$type] = $ratings->avg('rating');
        }

        // Calculate average urge ratings for the week
        $urgeRatings = $diaryCard->dailyEntries->flatMap(function ($entry) {
            return $entry->urgeRatings;
        })->groupBy('urge_type');

        foreach ($urgeRatings as $type => $ratings) {
            $urges[$type] = $ratings->avg('rating');
        }

        // Count action occurrences for the week
        $actionRecords = $diaryCard->dailyEntries->flatMap(function ($entry) {
            return $entry->actionRecords;
        })->groupBy('action_type');

        foreach ($actionRecords as $type => $records) {
            $actions[$type] = $records->filter(function ($record) {
                return $record->occurred;
            })->count();
        }

        // Calculate average skill use ratings for the week
        $skillUseRatings = $diaryCard->skillUseRatings->groupBy('skill_category');

        foreach ($skillUseRatings as $category => $ratings) {
            $skillUse[$category] = $ratings->avg('rating');
        }

        return [
            'emotions' => $emotions,
            'urges' => $urges,
            'actions' => $actions,
            'skillUse' => $skillUse
        ];
    }
}
