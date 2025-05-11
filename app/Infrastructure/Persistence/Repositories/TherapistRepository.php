<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Entities\Therapist;
use App\Domain\Entities\User;
use App\Domain\Repositories\Interfaces\TherapistRepositoryInterface;

class TherapistRepository extends BaseRepository implements TherapistRepositoryInterface
{
    /**
     * TherapistRepository constructor.
     * 
     * @param Therapist $model
     */
    public function __construct(Therapist $model)
    {
        parent::__construct($model);
    }

    /**
     * @inheritdoc
     */
    public function findByUserId(int $userId): ?Therapist
    {
        return $this->model->where('user_id', $userId)->first();
    }

    /**
     * @inheritdoc
     */
    public function createFromUser(User $user, array $data = []): Therapist
    {
        $data['user_id'] = $user->id;
        
        return $this->create($data);
    }

    /**
     * @inheritdoc
     */
    public function getAllWithClientCount()
    {
        return $this->model->withCount('clients')->get();
    }

    /**
     * @inheritdoc
     */
    public function findWithClients(string $id): ?Therapist
    {
        return $this->model->with(['clients', 'clients.user'])->find($id);
    }
}
