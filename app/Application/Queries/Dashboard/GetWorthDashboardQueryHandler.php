<?php

namespace App\Application\Queries\Dashboard;

use App\Application\DTOs\Dashboard\WorthDashboardDto;
use App\Application\Queries\QueryHandlerInterface;
use App\Domain\Repositories\Interfaces\ClientMilestoneRepositoryInterface;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;
use App\Domain\Repositories\Interfaces\ProgressAnalysisRepositoryInterface;
use Carbon\Carbon;

class GetWorthDashboardQueryHandler implements QueryHandlerInterface
{
    private ClientRepositoryInterface $clientRepository;
    private ProgressAnalysisRepositoryInterface $progressAnalysisRepository;
    private ClientMilestoneRepositoryInterface $clientMilestoneRepository;
    
    /**
     * Create a new handler instance.
     */
    public function __construct(
        ClientRepositoryInterface $clientRepository,
        ProgressAnalysisRepositoryInterface $progressAnalysisRepository,
        ClientMilestoneRepositoryInterface $clientMilestoneRepository
    ) {
        $this->clientRepository = $clientRepository;
        $this->progressAnalysisRepository = $progressAnalysisRepository;
        $this->clientMilestoneRepository = $clientMilestoneRepository;
    }
    
    /**
     * Handle the query.
     */
    public function handle(GetWorthDashboardQuery $query)
    {
        $filters = $query->filters;
        
        // Set default date range if not provided (last 30 days)
        $endDate = $filters['end_date'] ? Carbon::parse($filters['end_date']) : Carbon::now();
        $startDate = $filters['start_date'] ? Carbon::parse($filters['start_date']) : $endDate->copy()->subDays(30);
        
        // Get clients (applying filters if specified)
        $clients = $this->getClients($filters);
        
        // Get progress analyses for the specified date range
        $analyses = $this->getAnalyses($startDate, $endDate, $filters);
        
        // Apply risk level filter if specified
        if (!empty($filters['risk_level'])) {
            $analyses = $analyses->filter(function ($analysis) use ($filters) {
                return $analysis->risk_level == $filters['risk_level'];
            });
        }
        
        // Update filters to ensure they reflect what was actually used
        $filters['start_date'] = $startDate->format('Y-m-d');
        $filters['end_date'] = $endDate->format('Y-m-d');
        
        // Create and return dashboard DTO
        return WorthDashboardDto::fromAnalysisData($clients, $analyses, $filters);
    }
    
    /**
     * Get clients based on filters.
     */
    private function getClients(array $filters)
    {
        $query = $this->clientRepository->query();
        
        // Apply therapist filter if specified
        if (!empty($filters['therapist_id'])) {
            $query->where('therapist_id', $filters['therapist_id']);
        }
        
        // Apply organization filter if specified
        if (!empty($filters['organization_id'])) {
            $query->whereHas('therapist', function ($q) use ($filters) {
                $q->where('organization_id', $filters['organization_id']);
            });
        }
        
        return $query->get();
    }
    
    /**
     * Get progress analyses based on date range and filters.
     */
    private function getAnalyses(Carbon $startDate, Carbon $endDate, array $filters)
    {
        $query = $this->progressAnalysisRepository->query()
            ->whereBetween('analysis_date', [$startDate, $endDate]);
        
        // Filter by therapist if specified
        if (!empty($filters['therapist_id'])) {
            $query->whereHas('client', function ($q) use ($filters) {
                $q->where('therapist_id', $filters['therapist_id']);
            });
        }
        
        // Filter by organization if specified
        if (!empty($filters['organization_id'])) {
            $query->whereHas('client.therapist', function ($q) use ($filters) {
                $q->where('organization_id', $filters['organization_id']);
            });
        }
        
        // Filter by specific metric types if requested
        if (!empty($filters['metric_types'])) {
            $query->where(function ($q) use ($filters) {
                foreach ($filters['metric_types'] as $metricType) {
                    $q->orWhereJsonContains('metrics_data', ['metricType' => $metricType]);
                }
            });
        }
        
        return $query->with(['client', 'client.user', 'milestones'])->get();
    }
}
