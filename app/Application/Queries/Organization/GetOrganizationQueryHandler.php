<?php

namespace App\Application\Queries\Organization;

use App\Application\Queries\QueryHandlerInterface;
use App\Domain\Repositories\Interfaces\OrganizationRepositoryInterface;
use Exception;

class GetOrganizationQueryHandler implements QueryHandlerInterface
{
    /**
     * @var OrganizationRepositoryInterface
     */
    private OrganizationRepositoryInterface $organizationRepository;

    /**
     * GetOrganizationQueryHandler constructor.
     *
     * @param OrganizationRepositoryInterface $organizationRepository
     */
    public function __construct(OrganizationRepositoryInterface $organizationRepository)
    {
        $this->organizationRepository = $organizationRepository;
    }

    /**
     * Handle the get organization query.
     *
     * @param GetOrganizationQuery $query
     * @return array
     * @throws Exception
     */
    public function handle($query)
    {
        $organization = $this->organizationRepository->findById($query->getId());
        
        if (!$organization) {
            throw new Exception('Organization not found');
        }

        // Return organization as an array with relationships
        return [
            'id' => $organization->id,
            'name' => $organization->name,
            'address' => $organization->address,
            'contact_email' => $organization->contact_email,
            'contact_phone' => $organization->contact_phone,
            'status' => $organization->status,
            'created_at' => $organization->created_at,
            'updated_at' => $organization->updated_at,
            // Relationships data
            'admin_count' => $organization->organizationAdmins()->count(),
            'therapist_count' => $organization->therapists()->count(),
        ];
    }
}
