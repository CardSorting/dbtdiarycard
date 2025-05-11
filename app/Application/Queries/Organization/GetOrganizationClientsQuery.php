<?php

namespace App\Application\Queries\Organization;

use App\Application\Queries\QueryInterface;

class GetOrganizationClientsQuery implements QueryInterface
{
    /**
     * @var string
     */
    private string $organizationId;

    /**
     * @var bool
     */
    private bool $includeDiaryCards;

    /**
     * GetOrganizationClientsQuery constructor.
     *
     * @param string $organizationId
     * @param bool $includeDiaryCards
     */
    public function __construct(string $organizationId, bool $includeDiaryCards = false)
    {
        $this->organizationId = $organizationId;
        $this->includeDiaryCards = $includeDiaryCards;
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
    public function shouldIncludeDiaryCards(): bool
    {
        return $this->includeDiaryCards;
    }
}
