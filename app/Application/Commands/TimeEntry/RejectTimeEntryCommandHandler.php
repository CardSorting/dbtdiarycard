<?php

namespace App\Application\Commands\TimeEntry;

use App\Application\Commands\CommandHandlerInterface;
use App\Domain\Entities\TimeEntry;
use App\Domain\Enums\Permission;
use App\Domain\Enums\TimeEntryStatus;
use App\Domain\Repositories\Interfaces\TimeEntryRepositoryInterface;
use Illuminate\Support\Facades\Gate;
use Exception;

class RejectTimeEntryCommandHandler implements CommandHandlerInterface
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
     * Handle the reject time entry command.
     *
     * @param RejectTimeEntryCommand $command
     * @throws Exception
     * @return TimeEntry
     */
    public function handle($command): TimeEntry
    {
        // Find the time entry
        $timeEntry = $this->timeEntryRepository->findById($command->timeEntryId);
        
        if (!$timeEntry) {
            throw new Exception("Time entry not found.");
        }
        
        // Check if the rejector has permission to approve time entries
        if (!Gate::forUser(
            $this->timeEntryRepository->findUserById($command->rejectorId)
            )->check(Permission::ApproveTimeEntries->value)
        ) {
            throw new Exception("You do not have permission to reject time entries.");
        }
        
        // Check if the time entry is in a state that can be rejected
        if ($timeEntry->status !== TimeEntryStatus::PendingApproval) {
            throw new Exception("This time entry is not pending approval and cannot be rejected.");
        }
        
        // Validate that a reason was provided (should never be empty due to command constructor)
        if (empty($command->reason)) {
            throw new Exception("A reason for rejection is required.");
        }
        
        // Reject the time entry
        $timeEntry = $timeEntry->reject($command->reason, $command->rejectorId);
        
        return $timeEntry;
    }
}
