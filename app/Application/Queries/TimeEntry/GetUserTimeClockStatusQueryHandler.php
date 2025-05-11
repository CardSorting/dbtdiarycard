<?php

namespace App\Application\Queries\TimeEntry;

use App\Application\DTOs\TimeEntry\TimeClockStatusDto;
use App\Application\Queries\QueryHandlerInterface;
use App\Domain\Repositories\Interfaces\TimeEntryRepositoryInterface;

class GetUserTimeClockStatusQueryHandler implements QueryHandlerInterface
{
    /**
     * The time entry repository.
     *
     * @var TimeEntryRepositoryInterface
     */
    private TimeEntryRepositoryInterface $timeEntryRepository;

    /**
     * Create a new query handler.
     *
     * @param TimeEntryRepositoryInterface $timeEntryRepository
     */
    public function __construct(TimeEntryRepositoryInterface $timeEntryRepository)
    {
        $this->timeEntryRepository = $timeEntryRepository;
    }

    /**
     * Handle the query.
     *
     * @param GetUserTimeClockStatusQuery $query
     * @return TimeClockStatusDto
     */
    public function handle($query): TimeClockStatusDto
    {
        // Find active time entry for the user
        $activeTimeEntry = $this->timeEntryRepository->findActiveForUser($query->userId);
        
        // Create the response DTO
        return new TimeClockStatusDto(
            $activeTimeEntry !== null,
            $activeTimeEntry
        );
    }
}
