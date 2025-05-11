<?php

namespace App\Application\Commands\ProgressAnalysis;

use App\Application\Commands\CommandHandlerInterface;
use App\Application\DTOs\ProgressAnalysis\ProgressAnalysisDto;
use App\Domain\Repositories\Interfaces\ProgressAnalysisRepositoryInterface;
use App\Domain\Services\ProgressAnalysisServiceInterface;
use App\Domain\Entities\Client;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GenerateProgressAnalysisCommandHandler implements CommandHandlerInterface
{
    private ProgressAnalysisServiceInterface $progressAnalysisService;
    private ProgressAnalysisRepositoryInterface $progressAnalysisRepository;
    
    /**
     * Create a new command handler instance.
     */
    public function __construct(
        ProgressAnalysisServiceInterface $progressAnalysisService,
        ProgressAnalysisRepositoryInterface $progressAnalysisRepository
    ) {
        $this->progressAnalysisService = $progressAnalysisService;
        $this->progressAnalysisRepository = $progressAnalysisRepository;
    }
    
    /**
     * Execute the command.
     *
     * @param GenerateProgressAnalysisCommand $command
     * @return ProgressAnalysisDto
     * @throws ModelNotFoundException
     */
    public function handle($command)
    {
        $client = Client::findOrFail($command->getClientId());
        
        $progressAnalysis = $this->progressAnalysisService->generateAnalysisForClient(
            $client,
            $command->getStartDate(),
            $command->getEndDate()
        );
        
        // Save the generated analysis
        $savedAnalysis = $this->progressAnalysisRepository->save($progressAnalysis);
        
        // Return DTO with the results
        return ProgressAnalysisDto::fromEntity($savedAnalysis);
    }
}
