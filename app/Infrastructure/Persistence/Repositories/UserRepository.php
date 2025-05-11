<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;
use App\Domain\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    /**
     * UserRepository constructor.
     * 
     * @param User $model
     */
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    /**
     * @inheritdoc
     */
    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    /**
     * @inheritdoc
     */
    public function findByRole(UserRole $role)
    {
        return $this->model->where('role', $role->value)->get();
    }

    /**
     * @inheritdoc
     */
    public function createWithRole(array $data, UserRole $role): User
    {
        // Make sure we hash the password if it's provided in plain text
        if (isset($data['password']) && strlen($data['password']) < 60) {
            $data['password'] = Hash::make($data['password']);
        }

        $data['role'] = $role->value;
        
        return $this->create($data);
    }
}
