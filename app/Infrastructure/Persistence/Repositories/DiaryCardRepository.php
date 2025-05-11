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
        // Get client diary card completion data with a single efficient query
        $results = \DB::table('clients')
            ->join('users', 'clients.user_id', '=', 'users.id')
            ->leftJoin(\DB::raw('(
                SELECT 
                    client_id, 
                    COUNT(*) as total_cards,
                    SUM(CASE WHEN is_completed = 1 THEN 1 ELSE 0 END) as completed_cards
                FROM diary_cards
                GROUP BY client_id
            ) as dc'), 'clients.id', '=', 'dc.client_id')
            ->where('clients.case_manager_id', $caseManagerId)
            ->select(
                'clients.id as client_id',
                'users.name as client_name',
                \DB::raw('COALESCE(dc.total_cards, 0) as total_cards'),
                \DB::raw('COALESCE(dc.completed_cards, 0) as completed_cards'),
                \DB::raw('CASE WHEN COALESCE(dc.total_cards, 0) > 0 
                          THEN COALESCE(dc.completed_cards, 0) / COALESCE(dc.total_cards, 0)
                          ELSE 0 END as completion_rate')
            )
            ->get()
            ->map(function($item) {
                return [
                    'client_id' => $item->client_id,
                    'client_name' => $item->client_name,
                    'total_cards' => (int)$item->total_cards,
                    'completed_cards' => (int)$item->completed_cards,
                    'completion_rate' => (float)$item->completion_rate
                ];
            })
            ->toArray();
            
        return $results;
    }
    
    /**
     * Get weekly completion trend by case manager.
     */
    public function getWeeklyCompletionTrendByCaseManager(int $caseManagerId, int $weeks): array
    {
        $result = [];
        $now = \Carbon\Carbon::now();
        
        // Using a single query to get all weeks data at once is more efficient
        $weekData = [];
        $startDate = $now->copy()->subWeeks($weeks)->startOfWeek();
        
        // Build query to get aggregated weekly data
        $weeklyStats = \DB::table('diary_cards')
            ->join('clients', 'diary_cards.client_id', '=', 'clients.id')
            ->where('clients.case_manager_id', $caseManagerId)
            ->where('diary_cards.created_at', '>=', $startDate)
            ->select(
                \DB::raw('DATE_FORMAT(diary_cards.created_at, "%Y-%u") as week_key'),
                \DB::raw('MIN(DATE(diary_cards.created_at)) as week_start'),
                \DB::raw('COUNT(*) as total_cards'),
                \DB::raw('SUM(IF(diary_cards.is_completed = 1, 1, 0)) as completed_cards')
            )
            ->groupBy('week_key')
            ->orderBy('week_key', 'desc')
            ->get();
            
        // Convert to associative array by week
        foreach ($weeklyStats as $stat) {
            $weekData[$stat->week_key] = [
                'week' => $stat->week_start,
                'total_cards' => $stat->total_cards,
                'completed_cards' => $stat->completed_cards,
                'completion_rate' => $stat->total_cards > 0 ? $stat->completed_cards / $stat->total_cards : 0
            ];
        }
        
        // Fill in gaps and ensure all weeks are represented
        for ($i = 0; $i < $weeks; $i++) {
            $weekStart = $now->copy()->subWeeks($i)->startOfWeek();
            $weekKey = $weekStart->format('Y-W');
            
            if (isset($weekData[$weekKey])) {
                $result[] = $weekData[$weekKey];
            } else {
                $result[] = [
                    'week' => $weekStart->format('Y-m-d'),
                    'completion_rate' => 0,
                    'total_cards' => 0,
                    'completed_cards' => 0
                ];
            }
        }
        
        return $result;
    }
    
    /**
     * Get completion rate by client stage for a case manager.
     */
    public function getCompletionRateByClientStageByCaseManager(int $caseManagerId): array
    {
        // More efficient query using a single DB query with joins and aggregation
        $stageStats = \DB::table('clients')
            ->leftJoin(\DB::raw('(
                SELECT 
                    diary_cards.client_id,
                    COUNT(*) as total_cards,
                    SUM(CASE WHEN diary_cards.is_completed = 1 THEN 1 ELSE 0 END) as completed_cards
                FROM diary_cards
                GROUP BY diary_cards.client_id
            ) as dc'), 'clients.id', '=', 'dc.client_id')
            ->where('clients.case_manager_id', $caseManagerId)
            ->select(
                'clients.stage',
                \DB::raw('COUNT(clients.id) as client_count'),
                \DB::raw('SUM(COALESCE(dc.total_cards, 0)) as total_cards'),
                \DB::raw('SUM(COALESCE(dc.completed_cards, 0)) as completed_cards')
            )
            ->groupBy('clients.stage')
            ->get();
            
        $result = [];
        
        foreach ($stageStats as $stat) {
            $rate = $stat->total_cards > 0 ? $stat->completed_cards / $stat->total_cards : 0;
            
            $result[$stat->stage] = [
                'completion_rate' => $rate,
                'client_count' => $stat->client_count,
                'total_cards' => $stat->total_cards,
                'completed_cards' => $stat->completed_cards
            ];
        }
        
        return $result;
    }
    
    /**
     * Get compliance alerts by case manager.
     */
    public function getComplianceAlertsByCaseManager(int $caseManagerId): array
    {
        $now = \Carbon\Carbon::now();
        $alertThreshold = $now->copy()->subDays(7);
        $highAlertThreshold = $now->copy()->subDays(14);
        
        // More efficient approach using subqueries and joins
        $alerts = \DB::select("
            SELECT 
                c.id as client_id,
                u.name as client_name,
                c.stage,
                CASE 
                    WHEN d.last_entry IS NULL THEN 'No entries'
                    ELSE DATEDIFF(NOW(), d.last_entry)
                END as days_since_last_entry,
                CASE 
                    WHEN d.last_entry IS NULL OR d.last_entry < ? THEN 'high'
                    WHEN d.last_entry < ? THEN 'medium'
                    ELSE 'low'
                END as alert_level
            FROM clients c
            JOIN users u ON c.user_id = u.id
            LEFT JOIN (
                SELECT 
                    client_id, 
                    MAX(created_at) as last_entry
                FROM diary_cards
                GROUP BY client_id
            ) d ON c.id = d.client_id
            WHERE c.case_manager_id = ?
            AND c.status = 'active'
            AND (d.last_entry IS NULL OR d.last_entry < ?)
            ORDER BY 
                CASE WHEN d.last_entry IS NULL THEN 1 ELSE 0 END DESC,
                d.last_entry ASC
        ", [$highAlertThreshold, $alertThreshold, $caseManagerId, $alertThreshold]);
        
        // Convert stdClass objects to arrays
        return array_map(function($alert) {
            return (array) $alert;
        }, $alerts);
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
