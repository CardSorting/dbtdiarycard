<?php

namespace App\Application\Commands\TimeEntry;

use App\Application\Commands\CommandInterface;

class ApproveTimeEntryCommand implements CommandInterface
{
    /**
     * The user ID of the user (supervisor) approving the time entry.
     *
     * @var int
     */
    public int $approverId;

    /**
     * The time entry ID to approve.
     *
     * @var string
     */
    public string $timeEntryId;

    /**
     * Optional comment for the approval.
     *
     * @var string|null
     */
    public ?string $comment;

    /**
     * Create a new approve time entry command.
     *
     * @param int $approverId
     * @param string $timeEntryId
     * @param string|null $comment
     */
    public function __construct(
        int $approverId,
        string $timeEntryId,
        ?string $comment = null
    ) {
        $this->approverId = $approverId;
        $this->timeEntryId = $timeEntryId;
        $this->comment = $comment;
    }
}
