<?php

namespace App\Domain\Repositories\Interfaces;

use App\Domain\Entities\OrganizationAdmin;
use App\Domain\Entities\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface OrganizationAdminRepositoryInterface extends RepositoryInterface
{
    /**
     * Get organization admin by ID.
     *
     * @param string $id
     * @return OrganizationAdmin|null
     */
    public function findById(string $id): ?OrganizationAdmin;

    /**
     * Get organization admin by user ID.
     *
     * @param int $userId
     * @return OrganizationAdmin|null
     */
    public function findByUserId(int $userId): ?OrganizationAdmin;

    /**
     * Find all organization admins for a specific organization.
     *
     * @param string $organizationId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findByOrganizationId(string $organizationId);

    /**
     * Get paginated organization admins.
     *
     * @param string $organizationId
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function paginateByOrganization(string $organizationId, int $perPage = 15): LengthAwarePaginator;

    /**
     * Check if a user is an admin for a specific organization.
     *
     * @param int $userId
     * @param string $organizationId
     * @return bool
     */
    public function isAdminForOrganization(int $userId, string $organizationId): bool;

    /**
     * Update the permissions for an organization admin.
     *
     * @param string $id
     * @param array $permissions
     * @return OrganizationAdmin
     */
    public function updatePermissions(string $id, array $permissions): OrganizationAdmin;
}
