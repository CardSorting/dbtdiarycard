<?php

namespace App\Application\Queries\ProgressAnalysis;

use App\Application\DTOs\ProgressAnalysis\ProgressAnalysisDto;
use App\Application\Queries\QueryHandlerInterface;
use App\Domain\Repositories\Interfaces\ProgressAnalysisRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetClientProgressAnalysesQueryHandler implements QueryHandlerInterface
{
    private ProgressAnalysisRepositoryInterface $progressAnalysisRepository;
    
    /**
     * Create a new query handler instance.
     */
    public function __construct(ProgressAnalysisRepositoryInterface $progressAnalysisRepository)
    {
        $this->progressAnalysisRepository = $progressAnalysisRepository;
    }
    
    /**
     * Execute the query and return the results.
     *
     * @param GetClientProgressAnalysesQuery $query
     * @return array
     * @throws ModelNotFoundException
     */
    public function handle($query)
    {
        if ($query->getStartDate() && $query->getEndDate()) {
            // If both start and end dates are provided, get analyses within the date range
            $analyses = $this->progressAnalysisRepository->getByClientIdAndDateRange(
                $query->getClientId(),
                $query->getStartDate(),
                $query->getEndDate()
            );
        } else {
            // Otherwise, get all analyses for the client
            $analyses = $this->progressAnalysisRepository->getByClientId($query->getClientId());
        }
        
        // Apply limit if provided
        if ($query->getLimit() && $analyses->count() > $query->getLimit()) {
            $analyses = $analyses->take($query->getLimit());
        }
        
        // Convert to DTOs and return
        return ProgressAnalysisDto::fromCollection($analyses);
    }
}
