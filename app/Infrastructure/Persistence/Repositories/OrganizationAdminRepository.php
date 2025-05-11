<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Entities\OrganizationAdmin;
use App\Domain\Repositories\Interfaces\OrganizationAdminRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class OrganizationAdminRepository extends BaseRepository implements OrganizationAdminRepositoryInterface
{
    /**
     * OrganizationAdminRepository constructor.
     *
     * @param OrganizationAdmin $model
     */
    public function __construct(OrganizationAdmin $model)
    {
        parent::__construct($model);
    }

    /**
     * Get organization admin by ID.
     *
     * @param string $id
     * @return OrganizationAdmin|null
     */
    public function findById(string $id): ?OrganizationAdmin
    {
        return $this->model->find($id);
    }

    /**
     * Get organization admin by user ID.
     *
     * @param int $userId
     * @return OrganizationAdmin|null
     */
    public function findByUserId(int $userId): ?OrganizationAdmin
    {
        return $this->model->where('user_id', $userId)->first();
    }

    /**
     * Find all organization admins for a specific organization.
     *
     * @param string $organizationId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findByOrganizationId(string $organizationId)
    {
        return $this->model->where('organization_id', $organizationId)
                           ->with('user')
                           ->get();
    }

    /**
     * Get paginated organization admins.
     *
     * @param string $organizationId
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function paginateByOrganization(string $organizationId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->where('organization_id', $organizationId)
                           ->with('user')
                           ->paginate($perPage);
    }

    /**
     * Check if a user is an admin for a specific organization.
     *
     * @param int $userId
     * @param string $organizationId
     * @return bool
     */
    public function isAdminForOrganization(int $userId, string $organizationId): bool
    {
        return $this->model->where('user_id', $userId)
                           ->where('organization_id', $organizationId)
                           ->exists();
    }

    /**
     * Update the permissions for an organization admin.
     *
     * @param string $id
     * @param array $permissions
     * @return OrganizationAdmin
     */
    public function updatePermissions(string $id, array $permissions): OrganizationAdmin
    {
        $admin = $this->findById($id);
        
        if ($admin) {
            $admin->permissions = $permissions;
            $admin->save();
        }
        
        return $admin;
    }
}
