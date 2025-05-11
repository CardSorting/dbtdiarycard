<?php

namespace App\Domain\Repositories\Interfaces;

use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;

interface UserRepositoryInterface extends RepositoryInterface
{
    /**
     * Find a user by email.
     *
     * @param string $email
     * @return User|null
     */
    public function findByEmail(string $email): ?User;

    /**
     * Get all users by role.
     *
     * @param UserRole $role
     * @return mixed
     */
    public function findByRole(UserRole $role);

    /**
     * Create a new user with the given role.
     *
     * @param array $data
     * @param UserRole $role
     * @return User
     */
    public function createWithRole(array $data, UserRole $role): User;
}
