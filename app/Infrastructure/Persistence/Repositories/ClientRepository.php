<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Entities\Client;
use App\Domain\Entities\Therapist;
use App\Domain\Entities\User;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;

class ClientRepository extends BaseRepository implements ClientRepositoryInterface
{
    /**
     * ClientRepository constructor.
     * 
     * @param Client $model
     */
    public function __construct(Client $model)
    {
        parent::__construct($model);
    }

    /**
     * @inheritdoc
     */
    public function findByUserId(int $userId): ?Client
    {
        return $this->model->where('user_id', $userId)->first();
    }

    /**
     * @inheritdoc
     */
    public function createFromUser(User $user, Therapist $therapist, array $data = []): Client
    {
        $data['user_id'] = $user->id;
        $data['therapist_id'] = $therapist->id;
        
        return $this->create($data);
    }

    /**
     * @inheritdoc
     */
    public function findByTherapistId(string $therapistId)
    {
        return $this->model->where('therapist_id', $therapistId)
            ->with('user')
            ->get();
    }

    /**
     * @inheritdoc
     */
    public function findWithDiaryCards(string $id): ?Client
    {
        return $this->model->with('diaryCards')->find($id);
    }

    /**
     * @inheritdoc
     */
    public function findWithWeeklyData(string $id, string $weekStartDate): ?Client
    {
        return $this->model->with([
            'diaryCards' => function ($query) use ($weekStartDate) {
                $query->where('week_start_date', $weekStartDate)
                    ->with([
                        'dailyEntries.emotionRatings',
                        'dailyEntries.urgeRatings',
                        'dailyEntries.actionRecords',
                        'dailyEntries.substanceUseRecords',
                        'behaviorEntries',
                        'skillUseRatings',
                        'weeklySummary'
                    ]);
            }
        ])->find($id);
    }
}
