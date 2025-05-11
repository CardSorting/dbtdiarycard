<?php

namespace App\Application\Commands\TimeEntry;

use App\Application\Commands\CommandInterface;
use Carbon\Carbon;

class ClockOutCommand implements CommandInterface
{
    /**
     * The user ID of the user clocking out.
     *
     * @var int
     */
    public int $userId;

    /**
     * Optional specific time entry ID to clock out.
     * If not provided, the user's active time entry will be used.
     *
     * @var string|null
     */
    public ?string $timeEntryId;

    /**
     * Optional specific time to use for clock out.
     * If not provided, current time will be used.
     *
     * @var Carbon|null
     */
    public ?Carbon $clockOutTime;

    /**
     * The IP address where the clock-out was initiated.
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
     * Optional notes for this clock-out.
     *
     * @var string|null
     */
    public ?string $notes;

    /**
     * Create a new clock out command.
     *
     * @param int $userId
     * @param string|null $timeEntryId
     * @param Carbon|null $clockOutTime
     * @param string|null $ipAddress
     * @param array|null $geoLocation
     * @param string|null $notes
     */
    public function __construct(
        int $userId,
        ?string $timeEntryId = null,
        ?Carbon $clockOutTime = null,
        ?string $ipAddress = null,
        ?array $geoLocation = null,
        ?string $notes = null
    ) {
        $this->userId = $userId;
        $this->timeEntryId = $timeEntryId;
        $this->clockOutTime = $clockOutTime;
        $this->ipAddress = $ipAddress;
        $this->geoLocation = $geoLocation;
        $this->notes = $notes;
    }
}
