<?php

namespace App\Application\Commands\TimeEntry;

use App\Application\Commands\CommandHandlerInterface;
use App\Domain\Entities\TimeEntry;
use App\Domain\Repositories\Interfaces\TimeEntryRepositoryInterface;
use Carbon\Carbon;
use Exception;

class ClockOutCommandHandler implements CommandHandlerInterface
{
    /**
     * The time entry repository.
     *
     * @var TimeEntryRepositoryInterface
     */
    private TimeEntryRepositoryInterface $timeEntryRepository;

    /**
     * Create a new clock out command handler.
     *
     * @param TimeEntryRepositoryInterface $timeEntryRepository
     */
    public function __construct(TimeEntryRepositoryInterface $timeEntryRepository)
    {
        $this->timeEntryRepository = $timeEntryRepository;
    }

    /**
     * Handle the clock out command.
     *
     * @param ClockOutCommand $command
     * @throws Exception
     * @return TimeEntry
     */
    public function handle($command): TimeEntry
    {
        // Find the time entry to clock out
        $timeEntry = null;
        
        if ($command->timeEntryId) {
            // If timeEntryId is provided, find that specific entry
            $timeEntry = $this->timeEntryRepository->findById($command->timeEntryId);
            
            // Verify this entry belongs to the user
            if ($timeEntry && $timeEntry->user_id !== $command->userId) {
                throw new Exception("You cannot clock out someone else's time entry.");
            }
        } else {
            // Otherwise find the active time entry for this user
            $timeEntry = $this->timeEntryRepository->findActiveForUser($command->userId);
        }
        
        if (!$timeEntry) {
            throw new Exception("No active time entry found to clock out.");
        }
        
        if (!$timeEntry->isActive()) {
            throw new Exception("This time entry is already clocked out.");
        }
        
        // Update notes if provided
        if ($command->notes) {
            $timeEntry->notes = $command->notes;
        }
        
        // Clock out the entry
        $timeEntry->clockOut(
            $command->clockOutTime,
            $command->ipAddress,
            $command->geoLocation
        );
        
        // Here you might dispatch an event like UserClockedOut
        // $this->eventDispatcher->dispatch(new UserClockedOut($timeEntry));
        
        return $timeEntry;
    }
}
