<?php

namespace App\Application\Commands\TimeEntry;

use App\Application\Commands\CommandHandlerInterface;
use App\Domain\Entities\TimeEntry;
use App\Domain\Enums\Permission;
use App\Domain\Enums\TimeEntryStatus;
use App\Domain\Repositories\Interfaces\TimeEntryRepositoryInterface;
use Illuminate\Support\Facades\Gate;
use Exception;

class ApproveTimeEntryCommandHandler implements CommandHandlerInterface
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
     * Handle the approve time entry command.
     *
     * @param ApproveTimeEntryCommand $command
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
        
        // Check if the approver has permission to approve time entries
        if (!Gate::forUser(
            $this->timeEntryRepository->findUserById($command->approverId)
            )->check(Permission::ApproveTimeEntries->value)
        ) {
            throw new Exception("You do not have permission to approve time entries.");
        }
        
        // Check if the time entry is in a state that can be approved
        if ($timeEntry->status !== TimeEntryStatus::PendingApproval) {
            throw new Exception("This time entry is not pending approval and cannot be approved.");
        }
        
        // Update the comment if provided
        if ($command->comment) {
            $timeEntry->modification_reason = $command->comment;
        }
        
        // Approve the time entry
        $timeEntry = $timeEntry->approve($command->approverId);
        
        return $timeEntry;
    }
}
