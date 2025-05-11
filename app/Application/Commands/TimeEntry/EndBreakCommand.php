<?php

namespace App\Application\Commands\TimeEntry;

use App\Application\Commands\CommandInterface;

class EndBreakCommand implements CommandInterface
{
    /**
     * The user ID of the user ending a break.
     *
     * @var int
     */
    public int $userId;

    /**
     * The specific break ID to end.
     * If null, the user's current active break will be ended.
     *
     * @var string|null
     */
    public ?string $breakId;

    /**
     * Optional notes to add when ending the break.
     *
     * @var string|null
     */
    public ?string $notes;

    /**
     * Create a new end break command.
     *
     * @param int $userId
     * @param string|null $breakId
     * @param string|null $notes
     */
    public function __construct(
        int $userId,
        ?string $breakId = null,
        ?string $notes = null
    ) {
        $this->userId = $userId;
        $this->breakId = $breakId;
        $this->notes = $notes;
    }
}
