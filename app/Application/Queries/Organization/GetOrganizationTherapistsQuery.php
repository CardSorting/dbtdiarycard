<?php

namespace App\Application\Queries\Organization;

use App\Application\Queries\QueryInterface;

class GetOrganizationTherapistsQuery implements QueryInterface
{
    /**
     * @var string
     */
    private string $organizationId;

    /**
     * @var bool
     */
    private bool $includeClients;

    /**
     * GetOrganizationTherapistsQuery constructor.
     *
     * @param string $organizationId
     * @param bool $includeClients
     */
    public function __construct(string $organizationId, bool $includeClients = true)
    {
        $this->organizationId = $organizationId;
        $this->includeClients = $includeClients;
    }

    /**
     * @return string
     */
    public function getOrganizationId(): string
    {
        return $this->organizationId;
    }

    /**
     * @return bool
     */
    public function shouldIncludeClients(): bool
    {
        return $this->includeClients;
    }
}
