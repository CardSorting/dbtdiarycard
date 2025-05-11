<?php

namespace App\Application\Commands\DiaryCard;

use App\Application\Commands\CommandHandlerInterface;
use App\Domain\Repositories\Interfaces\DiaryCardRepositoryInterface;
use App\Domain\Services\RiskAssessmentService;
use Illuminate\Support\Facades\Log;

class AssessRiskFromDiaryCardCommandHandler implements CommandHandlerInterface
{
    /**
     * @var DiaryCardRepositoryInterface
     */
    private DiaryCardRepositoryInterface $diaryCardRepository;

    /**
     * @var RiskAssessmentService
     */
    private RiskAssessmentService $riskAssessmentService;

    /**
     * Create a new AssessRiskFromDiaryCardCommandHandler instance.
     */
    public function __construct(
        DiaryCardRepositoryInterface $diaryCardRepository,
        RiskAssessmentService $riskAssessmentService
    ) {
        $this->diaryCardRepository = $diaryCardRepository;
        $this->riskAssessmentService = $riskAssessmentService;
    }

    /**
     * Handle the command.
     */
    public function handle(AssessRiskFromDiaryCardCommand $command): array
    {
        $diaryCard = $this->diaryCardRepository->findById($command->diaryCardId);
        
        if (!$diaryCard) {
            Log::error("Diary card not found for ID: {$command->diaryCardId}");
            throw new \Exception("Diary card not found for ID: {$command->diaryCardId}");
        }
        
        try {
            // Assess risks from the diary card
            $assessments = $this->riskAssessmentService->assessRiskFromDiaryCard($diaryCard);
            
            Log::info("Risk assessment completed for diary card ID: {$diaryCard->id}", [
                'client_id' => $diaryCard->client_id,
                'assessment_count' => count($assessments),
            ]);
            
            return $assessments;
        } catch (\Exception $e) {
            Log::error("Error assessing risk from diary card", [
                'diary_card_id' => $diaryCard->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            throw $e;
        }
    }
}
