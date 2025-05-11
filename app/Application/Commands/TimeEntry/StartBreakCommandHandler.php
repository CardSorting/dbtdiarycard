<?php

namespace App\Application\Commands\TimeEntry;

use App\Application\Commands\CommandHandlerInterface;
use App\Domain\Entities\TimeBreak;
use App\Domain\Entities\TimeEntry;
use App\Domain\Repositories\Interfaces\TimeEntryRepositoryInterface;
use Exception;

class StartBreakCommandHandler implements CommandHandlerInterface
{
    /**
     * The time entry repository.
     *
     * @var TimeEntryRepositoryInterface
     */
    private TimeEntryRepositoryInterface $timeEntryRepository;

    /**
     * Create a new command handler instance.
     *
     * @param TimeEntryRepositoryInterface $timeEntryRepository
     */
    public function __construct(TimeEntryRepositoryInterface $timeEntryRepository)
    {
        $this->timeEntryRepository = $timeEntryRepository;
    }

    /**
     * Handle the start break command.
     *
     * @param StartBreakCommand $command
     * @throws Exception
     * @return TimeBreak
     */
    public function handle($command): TimeBreak
    {
        // Find the time entry to associate this break with
        $timeEntry = null;
        
        if ($command->timeEntryId) {
            // If timeEntryId is provided, find that specific entry
            $timeEntry = $this->timeEntryRepository->findById($command->timeEntryId);
            
            // Verify this entry belongs to the user
            if ($timeEntry && $timeEntry->user_id !== $command->userId) {
                throw new Exception("You cannot start a break on someone else's time entry.");
            }
        } else {
            // Otherwise find the active time entry for this user
            $timeEntry = $this->timeEntryRepository->findActiveForUser($command->userId);
        }
        
        if (!$timeEntry) {
            throw new Exception("No active time entry found to start a break. You must be clocked in first.");
        }
        
        // Start the break
        return $timeEntry->startBreak(
            $command->breakType,
            $command->userId,
            $command->notes
        );
    }
}
