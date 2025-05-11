<?php

namespace App\Application\Commands\Organization;

use App\Application\Commands\CommandInterface;

class CreateOrganizationCommand implements CommandInterface
{
    /**
     * @var string
     */
    private string $name;

    /**
     * @var string|null
     */
    private ?string $address;

    /**
     * @var string
     */
    private string $contactEmail;

    /**
     * @var string|null
     */
    private ?string $contactPhone;

    /**
     * @var string
     */
    private string $status;

    /**
     * CreateOrganizationCommand constructor.
     *
     * @param string $name
     * @param string $contactEmail
     * @param string|null $address
     * @param string|null $contactPhone
     * @param string $status
     */
    public function __construct(
        string $name,
        string $contactEmail,
        ?string $address = null,
        ?string $contactPhone = null,
        string $status = 'active'
    ) {
        $this->name = $name;
        $this->contactEmail = $contactEmail;
        $this->address = $address;
        $this->contactPhone = $contactPhone;
        $this->status = $status;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return string|null
     */
    public function getAddress(): ?string
    {
        return $this->address;
    }

    /**
     * @return string
     */
    public function getContactEmail(): string
    {
        return $this->contactEmail;
    }

    /**
     * @return string|null
     */
    public function getContactPhone(): ?string
    {
        return $this->contactPhone;
    }

    /**
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
}
