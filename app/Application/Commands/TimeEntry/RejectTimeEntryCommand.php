<?php

namespace App\Application\Commands\TimeEntry;

use App\Application\Commands\CommandInterface;

class RejectTimeEntryCommand implements CommandInterface
{
    /**
     * The user ID of the user (supervisor) rejecting the time entry.
     *
     * @var int
     */
    public int $rejectorId;

    /**
     * The time entry ID to reject.
     *
     * @var string
     */
    public string $timeEntryId;

    /**
     * The reason for rejection (required).
     *
     * @var string
     */
    public string $reason;

    /**
     * Create a new reject time entry command.
     *
     * @param int $rejectorId
     * @param string $timeEntryId
     * @param string $reason
     */
    public function __construct(
        int $rejectorId,
        string $timeEntryId,
        string $reason
    ) {
        $this->rejectorId = $rejectorId;
        $this->timeEntryId = $timeEntryId;
        $this->reason = $reason;
    }
}
