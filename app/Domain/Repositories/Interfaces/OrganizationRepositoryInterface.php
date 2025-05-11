<?php

namespace App\Domain\Repositories\Interfaces;

use App\Domain\Entities\Organization;
use Illuminate\Pagination\LengthAwarePaginator;

interface OrganizationRepositoryInterface extends RepositoryInterface
{
    /**
     * Get organization by ID.
     *
     * @param string $id
     * @return Organization|null
     */
    public function findById(string $id): ?Organization;

    /**
     * Get organization by name.
     *
     * @param string $name
     * @return Organization|null
     */
    public function findByName(string $name): ?Organization;

    /**
     * Get all active organizations.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findAllActive();

    /**
     * Get paginated organizations.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator;

    /**
     * Get all therapists for an organization.
     *
     * @param string $organizationId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getTherapists(string $organizationId);

    /**
     * Get all clients associated with an organization's therapists.
     *
     * @param string $organizationId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getClients(string $organizationId);
}
