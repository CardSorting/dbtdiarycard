<?php

namespace App\Application\Commands\Organization;

use App\Application\Commands\CommandInterface;

class AssignTherapistToOrganizationCommand implements CommandInterface
{
    /**
     * @var string
     */
    private string $therapistId;

    /**
     * @var string
     */
    private string $organizationId;

    /**
     * AssignTherapistToOrganizationCommand constructor.
     *
     * @param string $therapistId
     * @param string $organizationId
     */
    public function __construct(
        string $therapistId,
        string $organizationId
    ) {
        $this->therapistId = $therapistId;
        $this->organizationId = $organizationId;
    }

    /**
     * @return string
     */
    public function getTherapistId(): string
    {
        return $this->therapistId;
    }

    /**
     * @return string
     */
    public function getOrganizationId(): string
    {
        return $this->organizationId;
    }
}
