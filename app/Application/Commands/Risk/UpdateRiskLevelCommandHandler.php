<?php

namespace App\Application\Commands\Risk;

use App\Application\Commands\CommandHandlerInterface;
use App\Domain\Entities\User;
use App\Domain\Repositories\Interfaces\RiskAssessmentRepositoryInterface;
use App\Domain\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Log;

class UpdateRiskLevelCommandHandler implements CommandHandlerInterface
{
    /**
     * @var RiskAssessmentRepositoryInterface
     */
    private RiskAssessmentRepositoryInterface $riskAssessmentRepository;

    /**
     * @var UserRepositoryInterface
     */
    private UserRepositoryInterface $userRepository;

    /**
     * Create a new UpdateRiskLevelCommandHandler instance.
     */
    public function __construct(
        RiskAssessmentRepositoryInterface $riskAssessmentRepository,
        UserRepositoryInterface $userRepository
    ) {
        $this->riskAssessmentRepository = $riskAssessmentRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Handle the command.
     */
    public function handle(UpdateRiskLevelCommand $command)
    {
        $assessment = $this->riskAssessmentRepository->findById($command->riskAssessmentId);
        
        if (!$assessment) {
            Log::error("Risk assessment not found for ID: {$command->riskAssessmentId}");
            throw new \Exception("Risk assessment not found for ID: {$command->riskAssessmentId}");
        }
        
        // Get the user who updated the risk level, if any
        $updatedBy = null;
        if ($command->updatedById) {
            $updatedBy = $this->userRepository->findById($command->updatedById);
            
            if (!$updatedBy) {
                Log::warning("User not found for ID: {$command->updatedById}, proceeding without user reference");
            }
        }
        
        try {
            $oldLevel = $assessment->risk_level;
            
            // Update the risk level
            if ($oldLevel->severity() === $command->newRiskLevel->severity()) {
                // No change in level
                Log::info("No change in risk level for assessment ID: {$assessment->id}");
                return $assessment;
            }
            
            if ($command->newRiskLevel->severity() > $oldLevel->severity()) {
                // Escalating risk
                $assessment->escalateRisk($command->newRiskLevel, $command->reason);
                
                Log::info("Risk level escalated for assessment ID: {$assessment->id}", [
                    'old_level' => $oldLevel->value,
                    'new_level' => $command->newRiskLevel->value,
                    'reason' => $command->reason,
                    'updated_by' => $updatedBy ? $updatedBy->id : null,
                ]);
            } else {
                // De-escalating risk (regular update)
                $this->riskAssessmentRepository->update($assessment, [
                    'risk_level' => $command->newRiskLevel,
                    'notes' => trim($assessment->notes . "\n\nRisk level changed from {$oldLevel->label()} to {$command->newRiskLevel->label()}: {$command->reason}"),
                ]);
                
                Log::info("Risk level decreased for assessment ID: {$assessment->id}", [
                    'old_level' => $oldLevel->value,
                    'new_level' => $command->newRiskLevel->value,
                    'reason' => $command->reason,
                    'updated_by' => $updatedBy ? $updatedBy->id : null,
                ]);
            }
            
            // Mark as reviewed if a user is specified
            if ($updatedBy) {
                $assessment->markAsReviewed($updatedBy);
            }
            
            return $assessment;
        } catch (\Exception $e) {
            Log::error("Error updating risk level for assessment ID: {$assessment->id}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            throw $e;
        }
    }
}
