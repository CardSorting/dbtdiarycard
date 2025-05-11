<?php

namespace App\Application\Queries\Organization;

use App\Application\Queries\QueryInterface;

class GetOrganizationQuery implements QueryInterface
{
    /**
     * @var string
     */
    private string $id;

    /**
     * GetOrganizationQuery constructor.
     *
     * @param string $id
     */
    public function __construct(string $id)
    {
        $this->id = $id;
    }

    /**
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
}
