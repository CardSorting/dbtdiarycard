<?php

namespace App\Application\Commands\TimeEntry;

use App\Application\Commands\CommandInterface;
use Carbon\Carbon;

class CalculateOvertimeCommand implements CommandInterface
{
    /**
     * The organization ID to calculate overtime for.
     *
     * @var string
     */
    public string $organizationId;

    /**
     * The user ID to calculate overtime for.
     * If null, will calculate for all users in the organization.
     *
     * @var int|null
     */
    public ?int $userId;

    /**
     * The start date of the period to calculate overtime for.
     *
     * @var Carbon
     */
    public Carbon $startDate;

    /**
     * The end date of the period to calculate overtime for.
     *
     * @var Carbon
     */
    public Carbon $endDate;

    /**
     * The hours threshold per day before overtime kicks in.
     * Default is 8 hours.
     *
     * @var float
     */
    public float $dailyThreshold;

    /**
     * The hours threshold per week before overtime kicks in.
     * Default is 40 hours.
     *
     * @var float
     */
    public float $weeklyThreshold;

    /**
     * Create a new calculate overtime command.
     *
     * @param string $organizationId
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @param int|null $userId
     * @param float $dailyThreshold
     * @param float $weeklyThreshold
     */
    public function __construct(
        string $organizationId,
        Carbon $startDate,
        Carbon $endDate,
        ?int $userId = null,
        float $dailyThreshold = 8.0,
        float $weeklyThreshold = 40.0
    ) {
        $this->organizationId = $organizationId;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->userId = $userId;
        $this->dailyThreshold = $dailyThreshold;
        $this->weeklyThreshold = $weeklyThreshold;
    }
}
