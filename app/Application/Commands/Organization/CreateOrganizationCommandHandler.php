<?php

namespace App\Application\Commands\Organization;

use App\Application\Commands\CommandHandlerInterface;
use App\Domain\Repositories\Interfaces\OrganizationRepositoryInterface;

class CreateOrganizationCommandHandler implements CommandHandlerInterface
{
    /**
     * @var OrganizationRepositoryInterface
     */
    private OrganizationRepositoryInterface $organizationRepository;

    /**
     * CreateOrganizationCommandHandler constructor.
     *
     * @param OrganizationRepositoryInterface $organizationRepository
     */
    public function __construct(OrganizationRepositoryInterface $organizationRepository)
    {
        $this->organizationRepository = $organizationRepository;
    }

    /**
     * Handle the create organization command.
     *
     * @param CreateOrganizationCommand $command
     * @return string The ID of the created organization
     */
    public function handle($command)
    {
        $organization = $this->organizationRepository->create([
            'name' => $command->getName(),
            'address' => $command->getAddress(),
            'contact_email' => $command->getContactEmail(),
            'contact_phone' => $command->getContactPhone(),
            'status' => $command->getStatus(),
        ]);

        return $organization->id;
    }
}
