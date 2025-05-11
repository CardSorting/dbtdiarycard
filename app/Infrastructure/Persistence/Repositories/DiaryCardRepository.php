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
