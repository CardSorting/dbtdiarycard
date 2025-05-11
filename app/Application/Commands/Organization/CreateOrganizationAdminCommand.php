<?php

namespace App\Application\Commands\Organization;

use App\Application\Commands\CommandInterface;

class CreateOrganizationAdminCommand implements CommandInterface
{
    /**
     * @var int
     */
    private int $userId;

    /**
     * @var string
     */
    private string $organizationId;

    /**
     * @var array|null
     */
    private ?array $permissions;

    /**
     * CreateOrganizationAdminCommand constructor.
     *
     * @param int $userId
     * @param string $organizationId
     * @param array|null $permissions
     */
    public function __construct(
        int $userId,
        string $organizationId,
        ?array $permissions = null
    ) {
        $this->userId = $userId;
        $this->organizationId = $organizationId;
        $this->permissions = $permissions;
    }

    /**
     * @return int
     */
    public function getUserId(): int
    {
        return $this->userId;
    }

    /**
     * @return string
     */
    public function getOrganizationId(): string
    {
        return $this->organizationId;
    }

    /**
     * @return array|null
     */
    public function getPermissions(): ?array
    {
        return $this->permissions;
    }
}
