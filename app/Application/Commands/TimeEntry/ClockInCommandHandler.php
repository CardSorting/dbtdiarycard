<?php

namespace App\Application\Commands\TimeEntry;

use App\Application\Commands\CommandHandlerInterface;
use App\Domain\Entities\TimeEntry;
use App\Domain\Enums\TimeEntryStatus;
use App\Domain\Repositories\Interfaces\TimeEntryRepositoryInterface;
use Carbon\Carbon;
use Exception;

class ClockInCommandHandler implements CommandHandlerInterface
{
    /**
     * The time entry repository.
     *
     * @var TimeEntryRepositoryInterface
     */
    private TimeEntryRepositoryInterface $timeEntryRepository;

    /**
     * Create a new clock in command handler.
     *
     * @param TimeEntryRepositoryInterface $timeEntryRepository
     */
    public function __construct(TimeEntryRepositoryInterface $timeEntryRepository)
    {
        $this->timeEntryRepository = $timeEntryRepository;
    }

    /**
     * Handle the clock in command.
     *
     * @param ClockInCommand $command
     * @throws Exception
     * @return TimeEntry
     */
    public function handle($command): TimeEntry
    {
        // Check if user already has an active time entry
        $activeEntry = $this->timeEntryRepository->findActiveForUser($command->userId);
        
        if ($activeEntry) {
            throw new Exception("User already has an active time entry. Please clock out first.");
        }
        
        // Create a new time entry
        $timeEntry = $this->timeEntryRepository->create([
            'user_id' => $command->userId,
            'organization_id' => $command->organizationId,
            'clock_in' => Carbon::now(),
            'status' => TimeEntryStatus::Active,
            'ip_address' => $command->ipAddress,
            'geo_location' => $command->geoLocation,
            'notes' => $command->notes,
        ]);
        
        // Here you might dispatch an event like UserClockedIn
        // $this->eventDispatcher->dispatch(new UserClockedIn($timeEntry));
        
        return $timeEntry;
    }
}
