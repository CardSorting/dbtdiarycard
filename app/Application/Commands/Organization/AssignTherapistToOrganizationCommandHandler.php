<?php

namespace App\Application\Commands\Organization;

use App\Application\Commands\CommandHandlerInterface;
use App\Domain\Repositories\Interfaces\OrganizationRepositoryInterface;
use App\Domain\Repositories\Interfaces\TherapistRepositoryInterface;
use Exception;

class AssignTherapistToOrganizationCommandHandler implements CommandHandlerInterface
{
    /**
     * @var TherapistRepositoryInterface
     */
    private TherapistRepositoryInterface $therapistRepository;

    /**
     * @var OrganizationRepositoryInterface
     */
    private OrganizationRepositoryInterface $organizationRepository;

    /**
     * AssignTherapistToOrganizationCommandHandler constructor.
     *
     * @param TherapistRepositoryInterface $therapistRepository
     * @param OrganizationRepositoryInterface $organizationRepository
     */
    public function __construct(
        TherapistRepositoryInterface $therapistRepository,
        OrganizationRepositoryInterface $organizationRepository
    ) {
        $this->therapistRepository = $therapistRepository;
        $this->organizationRepository = $organizationRepository;
    }

    /**
     * Handle the assign therapist to organization command.
     *
     * @param AssignTherapistToOrganizationCommand $command
     * @return bool
     * @throws Exception
     */
    public function handle($command)
    {
        $therapist = $this->therapistRepository->findById($command->getTherapistId());
        
        if (!$therapist) {
            throw new Exception('Therapist not found');
        }

        $organization = $this->organizationRepository->findById($command->getOrganizationId());
        
        if (!$organization) {
            throw new Exception('Organization not found');
        }

        if (!$organization->isActive()) {
            throw new Exception('Cannot assign a therapist to an inactive organization');
        }

        // Update the therapist to be part of the organization
        $this->therapistRepository->update($therapist->id, [
            'organization_id' => $organization->id
        ]);

        return true;
    }
}
