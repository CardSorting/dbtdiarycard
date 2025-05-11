<?php

namespace App\Application\Commands\TimeEntry;

use App\Application\Commands\CommandInterface;

class ClockInCommand implements CommandInterface
{
    /**
     * The user ID of the user clocking in.
     *
     * @var int
     */
    public int $userId;

    /**
     * The organization ID to associate with this time entry.
     *
     * @var string
     */
    public string $organizationId;

    /**
     * The IP address where the clock-in was initiated.
     *
     * @var string|null
     */
    public ?string $ipAddress;

    /**
     * Optional geolocation data.
     *
     * @var array|null
     */
    public ?array $geoLocation;

    /**
     * Optional notes for this clock-in.
     *
     * @var string|null
     */
    public ?string $notes;

    /**
     * Create a new clock in command.
     *
     * @param int $userId
     * @param string $organizationId
     * @param string|null $ipAddress
     * @param array|null $geoLocation
     * @param string|null $notes
     */
    public function __construct(
        int $userId,
        string $organizationId,
        ?string $ipAddress = null,
        ?array $geoLocation = null,
        ?string $notes = null
    ) {
        $this->userId = $userId;
        $this->organizationId = $organizationId;
        $this->ipAddress = $ipAddress;
        $this->geoLocation = $geoLocation;
        $this->notes = $notes;
    }
}
