<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Entities\Organization;
use App\Domain\Repositories\Interfaces\OrganizationRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class OrganizationRepository extends BaseRepository implements OrganizationRepositoryInterface
{
    /**
     * OrganizationRepository constructor.
     *
     * @param Organization $model
     */
    public function __construct(Organization $model)
    {
        parent::__construct($model);
    }

    /**
     * Get organization by ID.
     *
     * @param string $id
     * @return Organization|null
     */
    public function findById(string $id): ?Organization
    {
        return $this->model->find($id);
    }

    /**
     * Get organization by name.
     *
     * @param string $name
     * @return Organization|null
     */
    public function findByName(string $name): ?Organization
    {
        return $this->model->where('name', $name)->first();
    }

    /**
     * Get all active organizations.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findAllActive()
    {
        return $this->model->where('status', 'active')->get();
    }

    /**
     * Get paginated organizations.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->paginate($perPage);
    }

    /**
     * Get all therapists for an organization.
     *
     * @param string $organizationId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getTherapists(string $organizationId)
    {
        $organization = $this->findById($organizationId);
        
        if (!$organization) {
            return collect();
        }
        
        return $organization->therapists;
    }

    /**
     * Get all clients associated with an organization's therapists.
     *
     * @param string $organizationId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getClients(string $organizationId)
    {
        $organization = $this->findById($organizationId);
        
        if (!$organization) {
            return collect();
        }
        
        return $organization->clients()->get();
    }
}
