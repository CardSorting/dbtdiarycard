<?php

namespace App\Application\Commands\Milestone;

use App\Application\Commands\CommandHandlerInterface;
use App\Application\DTOs\Milestone\MilestoneDto;
use App\Domain\Repositories\Interfaces\ClientMilestoneRepositoryInterface;
use App\Domain\Services\MilestoneServiceInterface;
use App\Domain\Entities\Client;
use App\Domain\Entities\ProgressAnalysis;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CreateMilestoneCommandHandler implements CommandHandlerInterface
{
    private MilestoneServiceInterface $milestoneService;
    private ClientMilestoneRepositoryInterface $milestoneRepository;
    
    /**
     * Create a new command handler instance.
     */
    public function __construct(
        MilestoneServiceInterface $milestoneService,
        ClientMilestoneRepositoryInterface $milestoneRepository
    ) {
        $this->milestoneService = $milestoneService;
        $this->milestoneRepository = $milestoneRepository;
    }
    
    /**
     * Execute the command.
     *
     * @param CreateMilestoneCommand $command
     * @return MilestoneDto
     * @throws ModelNotFoundException
     */
    public function handle($command)
    {
        $client = Client::findOrFail($command->getClientId());
        
        $progressAnalysis = null;
        if ($command->getProgressAnalysisId()) {
            $progressAnalysis = ProgressAnalysis::findOrFail($command->getProgressAnalysisId());
        }
        
        // Create the milestone using the service
        $milestone = $this->milestoneService->createMilestone(
            $client,
            $command->getMilestoneType(),
            $progressAnalysis,
            $command->getDescription()
        );
        
        // Set additional properties not set by the service
        $milestone->achieved_date = $command->getAchievedDate();
        $milestone->is_significant = $command->isSignificant();
        $milestone->verified_by_id = $command->getVerifiedById();
        
        // Add supporting evidence if provided
        if ($command->getSupportingEvidence()) {
            foreach ($command->getSupportingEvidence() as $evidence) {
                $milestone->addSupportingEvidence($evidence['type'], $evidence['value']);
            }
        }
        
        // Save the milestone
        $savedMilestone = $this->milestoneRepository->save($milestone);
        
        // Return DTO with the results
        return MilestoneDto::fromEntity($savedMilestone);
    }
}
