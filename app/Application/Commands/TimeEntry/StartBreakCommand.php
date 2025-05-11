<?php

namespace App\Application\Commands\TimeEntry;

use App\Application\Commands\CommandInterface;
use App\Domain\Enums\BreakType;

class StartBreakCommand implements CommandInterface
{
    /**
     * The user ID of the user starting a break.
     *
     * @var int
     */
    public int $userId;

    /**
     * The time entry ID to associate this break with.
     * If null, the user's active time entry will be used.
     *
     * @var string|null
     */
    public ?string $timeEntryId;

    /**
     * The type of break being taken.
     *
     * @var BreakType
     */
    public BreakType $breakType;

    /**
     * Optional notes for this break.
     *
     * @var string|null
     */
    public ?string $notes;

    /**
     * Create a new start break command.
     *
     * @param int $userId
     * @param BreakType $breakType
     * @param string|null $timeEntryId
     * @param string|null $notes
     */
    public function __construct(
        int $userId,
        BreakType $breakType,
        ?string $timeEntryId = null,
        ?string $notes = null
    ) {
        $this->userId = $userId;
        $this->breakType = $breakType;
        $this->timeEntryId = $timeEntryId;
        $this->notes = $notes;
    }
}
