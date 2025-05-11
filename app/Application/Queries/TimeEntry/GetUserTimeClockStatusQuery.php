<?php

namespace App\Application\Queries\TimeEntry;

use App\Application\Queries\QueryInterface;

class GetUserTimeClockStatusQuery implements QueryInterface
{
    /**
     * The user ID to get the time clock status for.
     *
     * @var int
     */
    public int $userId;

    /**
     * Create a new query.
     *
     * @param int $userId
     */
    public function __construct(int $userId)
    {
        $this->userId = $userId;
    }
}
