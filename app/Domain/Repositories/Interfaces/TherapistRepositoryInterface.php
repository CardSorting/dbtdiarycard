<?php

namespace App\Domain\Repositories\Interfaces;

use App\Domain\Entities\Therapist;
use App\Domain\Entities\User;

interface TherapistRepositoryInterface extends RepositoryInterface
{
    /**
     * Find a therapist by user id.
     *
     * @param int $userId
     * @return Therapist|null
     */
    public function findByUserId(int $userId): ?Therapist;

    /**
     * Create a therapist from a user.
     *
     * @param User $user
     * @param array $data
     * @return Therapist
     */
    public function createFromUser(User $user, array $data = []): Therapist;

    /**
     * Get all therapists with their client count.
     *
     * @return mixed
     */
    public function getAllWithClientCount();

    /**
     * Get a therapist with their clients.
     *
     * @param string $id
     * @return Therapist|null
     */
    public function findWithClients(string $id): ?Therapist;
}
