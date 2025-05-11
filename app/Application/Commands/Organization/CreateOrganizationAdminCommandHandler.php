<?php

namespace App\Application\Commands\Organization;

use App\Application\Commands\CommandHandlerInterface;
use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;
use App\Domain\Repositories\Interfaces\OrganizationAdminRepositoryInterface;
use App\Domain\Repositories\Interfaces\OrganizationRepositoryInterface;
use App\Domain\Repositories\Interfaces\UserRepositoryInterface;
use Exception;

class CreateOrganizationAdminCommandHandler implements CommandHandlerInterface
{
    /**
     * @var OrganizationAdminRepositoryInterface
     */
    private OrganizationAdminRepositoryInterface $organizationAdminRepository;

    /**
     * @var OrganizationRepositoryInterface
     */
    private OrganizationRepositoryInterface $organizationRepository;

    /**
     * @var UserRepositoryInterface
     */
    private UserRepositoryInterface $userRepository;

    /**
     * CreateOrganizationAdminCommandHandler constructor.
     *
     * @param OrganizationAdminRepositoryInterface $organizationAdminRepository
     * @param OrganizationRepositoryInterface $organizationRepository
     * @param UserRepositoryInterface $userRepository
     */
    public function __construct(
        OrganizationAdminRepositoryInterface $organizationAdminRepository,
        OrganizationRepositoryInterface $organizationRepository,
        UserRepositoryInterface $userRepository
    ) {
        $this->organizationAdminRepository = $organizationAdminRepository;
        $this->organizationRepository = $organizationRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Handle the create organization admin command.
     *
     * @param CreateOrganizationAdminCommand $command
     * @return string The ID of the created organization admin
     * @throws Exception
     */
    public function handle($command)
    {
        $user = $this->userRepository->findById($command->getUserId());
        
        if (!$user) {
            throw new Exception('User not found');
        }

        $organization = $this->organizationRepository->findById($command->getOrganizationId());
        
        if (!$organization) {
            throw new Exception('Organization not found');
        }

        // Update user role to OrganizationAdmin if not already
        if ($user->role !== UserRole::OrganizationAdmin) {
            $this->userRepository->update($user->id, [
                'role' => UserRole::OrganizationAdmin
            ]);
        }

        // Check if this user is already an admin for this organization
        if ($this->organizationAdminRepository->isAdminForOrganization($user->id, $organization->id)) {
            throw new Exception('User is already an admin for this organization');
        }

        $organizationAdmin = $this->organizationAdminRepository->create([
            'user_id' => $user->id,
            'organization_id' => $organization->id,
            'permissions' => $command->getPermissions(),
        ]);

        return $organizationAdmin->id;
    }
}
