<?php

namespace App\Application\Commands\TimeEntry;

use App\Application\Commands\CommandHandlerInterface;
use App\Domain\Entities\TimeBreak;
use App\Domain\Repositories\Interfaces\TimeEntryRepositoryInterface;
use Exception;

class EndBreakCommandHandler implements CommandHandlerInterface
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
     * Handle the end break command.
     *
     * @param EndBreakCommand $command
     * @throws Exception
     * @return TimeBreak
     */
    public function handle($command): TimeBreak
    {
        // If a specific break ID is provided, find and end that break
        if ($command->breakId) {
            $break = TimeBreak::find($command->breakId);
            
            if (!$break) {
                throw new Exception("Break not found.");
            }
            
            // Verify that this break belongs to the user
            $timeEntry = $break->timeEntry;
            if ($timeEntry->user_id !== $command->userId) {
                throw new Exception("You cannot end someone else's break.");
            }
            
            // Check if the break is already ended
            if (!$break->isActive()) {
                throw new Exception("This break has already ended.");
            }
            
            // End the break
            if ($command->notes) {
                $break->notes = $command->notes;
            }
            
            return $break->endBreak();
        }
        
        // Otherwise, find the user's active time entry and end its active break
        $activeTimeEntry = $this->timeEntryRepository->findActiveForUser($command->userId);
        
        if (!$activeTimeEntry) {
            throw new Exception("You don't have an active time entry.");
        }
        
        $activeBreak = $activeTimeEntry->activeBreak();
        
        if (!$activeBreak) {
            throw new Exception("You don't have an active break to end.");
        }
        
        // Update notes if provided
        if ($command->notes) {
            $activeBreak->notes = $command->notes;
            $activeBreak->save();
        }
        
        // End the break and return it
        return $activeBreak->endBreak();
    }
}
