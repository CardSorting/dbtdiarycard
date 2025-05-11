<?php

namespace App\Domain\Repositories\Interfaces;

use App\Domain\Entities\Client;
use App\Domain\Entities\Therapist;
use App\Domain\Entities\User;

interface ClientRepositoryInterface extends RepositoryInterface
{
    /**
     * Find a client by user id.
     *
     * @param int $userId
     * @return Client|null
     */
    public function findByUserId(int $userId): ?Client;

    /**
     * Create a client from a user and associate it with a therapist.
     *
     * @param User $user
     * @param Therapist $therapist
     * @param array $data
     * @return Client
     */
    public function createFromUser(User $user, Therapist $therapist, array $data = []): Client;

    /**
     * Find clients by therapist id.
     *
     * @param string $therapistId
     * @return mixed
     */
    public function findByTherapistId(string $therapistId);

    /**
     * Find a client with their diary cards.
     *
     * @param string $id
     * @return Client|null
     */
    public function findWithDiaryCards(string $id): ?Client;

    /**
     * Find a client with all related diary card data for a specific week.
     *
     * @param string $id
     * @param string $weekStartDate
     * @return Client|null
     */
    public function findWithWeeklyData(string $id, string $weekStartDate): ?Client;
}
