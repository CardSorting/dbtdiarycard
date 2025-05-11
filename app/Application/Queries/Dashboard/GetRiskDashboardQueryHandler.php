<?php

namespace App\Application\Queries\Dashboard;

use App\Application\DTOs\Dashboard\RiskDashboardDto;
use App\Application\DTOs\Risk\RiskAssessmentDto;
use App\Application\Queries\QueryHandlerInterface;
use App\Domain\Enums\RiskLevel;
use App\Domain\Enums\RiskType;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;
use App\Domain\Repositories\Interfaces\RiskAlertRepositoryInterface;
use App\Domain\Repositories\Interfaces\RiskAssessmentRepositoryInterface;
use App\Domain\Services\RiskAssessmentService;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class GetRiskDashboardQueryHandler implements QueryHandlerInterface
{
    private RiskAssessmentRepositoryInterface $riskAssessmentRepository;
    private RiskAlertRepositoryInterface $riskAlertRepository;
    private ClientRepositoryInterface $clientRepository;
    private RiskAssessmentService $riskAssessmentService;

    /**
     * Create a new GetRiskDashboardQueryHandler instance.
     */
    public function __construct(
        RiskAssessmentRepositoryInterface $riskAssessmentRepository,
        RiskAlertRepositoryInterface $riskAlertRepository,
        ClientRepositoryInterface $clientRepository,
        RiskAssessmentService $riskAssessmentService
    ) {
        $this->riskAssessmentRepository = $riskAssessmentRepository;
        $this->riskAlertRepository = $riskAlertRepository;
        $this->clientRepository = $clientRepository;
        $this->riskAssessmentService = $riskAssessmentService;
    }

    /**
     * Handle the query.
     */
    public function handle(GetRiskDashboardQuery $query): RiskDashboardDto
    {
        // Apply filters
        $filters = $this->buildFilters($query);
        
        // Get high risk clients
        $highRiskClients = $this->getHighRiskClients($filters);
        
        // Get critical risk assessments
        $criticalRiskAssessments = $this->getCriticalRiskAssessments($filters);
        
        // Get recent alerts
        $recentAlerts = $this->getRecentAlerts($filters);
        
        // Calculate risk distribution
        $riskDistribution = $this->calculateRiskDistribution($filters);
        
        // Calculate risk trends
        $riskTrends = $this->calculateRiskTrends($filters);
        
        // Create and return DTO
        return RiskDashboardDto::fromRawData(
            $highRiskClients,
            $criticalRiskAssessments,
            $recentAlerts,
            $riskDistribution,
            $riskTrends
        );
    }
    
    /**
     * Build filters from query parameters.
     */
    private function buildFilters(GetRiskDashboardQuery $query): array
    {
        $filters = [];
        
        if ($query->organizationId) {
            $filters['organization_id'] = $query->organizationId;
        }
        
        if ($query->therapistId) {
            $filters['therapist_id'] = $query->therapistId;
        }
        
        if ($query->riskType) {
            $filters['risk_type'] = $query->riskType;
        }
        
        if ($query->riskLevel) {
            $filters['risk_level'] = $query->riskLevel;
        }
        
        if ($query->startDate) {
            $filters['start_date'] = Carbon::parse($query->startDate);
        }
        
        if ($query->endDate) {
            $filters['end_date'] = Carbon::parse($query->endDate);
        }
        
        if ($query->activeOnly) {
            $filters['is_active'] = true;
        }
        
        return $filters;
    }
    
    /**
     * Get high risk clients.
     */
    private function getHighRiskClients(array $filters): array
    {
        // Apply specific filter for high risk
        $highRiskFilters = array_merge($filters, [
            'risk_level' => [RiskLevel::High->value, RiskLevel::Critical->value],
        ]);
        
        $clients = $this->riskAssessmentRepository->findClientsWithHighRisk();
        
        // Apply organization filter if provided
        if (isset($filters['organization_id'])) {
            $clients = $clients->filter(function ($client) use ($filters) {
                return $client->organization_id === $filters['organization_id'];
            });
        }
        
        // Apply therapist filter if provided
        if (isset($filters['therapist_id'])) {
            $clients = $clients->filter(function ($client) use ($filters) {
                return $client->therapist_id === $filters['therapist_id'];
            });
        }
        
        return $clients->map(function ($client) {
            $latestAssessments = $this->riskAssessmentRepository->findLatestByClient($client, 1);
            $highestRisk = $latestAssessments->sortByDesc(function ($assessment) {
                return $assessment->risk_level->severity();
            })->first();
            
            return [
                'id' => $client->id,
                'name' => $client->name,
                'highest_risk_level' => $highestRisk ? $highestRisk->risk_level->value : null,
                'highest_risk_type' => $highestRisk ? $highestRisk->risk_type->value : null,
                'last_assessment_date' => $highestRisk ? $highestRisk->generated_at->format('Y-m-d') : null,
            ];
        })->toArray();
    }
    
    /**
     * Get critical risk assessments.
     */
    private function getCriticalRiskAssessments(array $filters): array
    {
        // Set specific filter for critical risk
        $criticalFilters = array_merge($filters, [
            'risk_level' => RiskLevel::Critical->value,
        ]);
        
        $assessments = $this->riskAssessmentRepository->findCriticalRiskAssessments();
        
        // Apply date filters
        if (isset($filters['start_date'])) {
            $assessments = $assessments->filter(function ($assessment) use ($filters) {
                return $assessment->generated_at >= $filters['start_date'];
            });
        }
        
        if (isset($filters['end_date'])) {
            $assessments = $assessments->filter(function ($assessment) use ($filters) {
                return $assessment->generated_at <= $filters['end_date'];
            });
        }
        
        // Apply risk type filter
        if (isset($filters['risk_type'])) {
            $assessments = $assessments->filter(function ($assessment) use ($filters) {
                return $assessment->risk_type->value === $filters['risk_type'];
            });
        }
        
        return $assessments->map(function ($assessment) {
            $client = $assessment->client;
            
            return [
                'id' => $assessment->id,
                'client_id' => $client->id,
                'client_name' => $client->name,
                'risk_type' => $assessment->risk_type->value,
                'risk_type_label' => $assessment->risk_type->label(),
                'risk_level' => $assessment->risk_level->value,
                'risk_level_label' => $assessment->risk_level->label(),
                'generated_at' => $assessment->generated_at->format('Y-m-d H:i:s'),
                'is_reviewed' => $assessment->isReviewed(),
                'notes' => $assessment->notes,
            ];
        })->toArray();
    }
    
    /**
     * Get recent alerts.
     */
    private function getRecentAlerts(array $filters): array
    {
        // Get alerts for all clients fitting the filters
        $clientIds = Collection::make();
        
        if (isset($filters['organization_id'])) {
            $clients = $this->clientRepository->findByOrganizationId($filters['organization_id']);
            $clientIds = $clientIds->merge($clients->pluck('id'));
        }
        
        if (isset($filters['therapist_id'])) {
            $clients = $this->clientRepository->findByTherapistId($filters['therapist_id']);
            $clientIds = $clientIds->merge($clients->pluck('id'));
        }
        
        $alerts = Collection::make();
        
        foreach ($clientIds->unique() as $clientId) {
            $clientAlerts = $this->riskAlertRepository->findByClientId($clientId);
            $alerts = $alerts->merge($clientAlerts);
        }
        
        // If no specific filters, get all recent unresolved alerts
        if ($clientIds->isEmpty()) {
            $pendingAlerts = $this->riskAlertRepository->findPendingAlerts();
            $escalatedAlerts = $this->riskAlertRepository->findUnacknowledgedEscalations();
            
            $alerts = $alerts->merge($pendingAlerts)->merge($escalatedAlerts);
        }
        
        // Apply date filters
        if (isset($filters['start_date'])) {
            $alerts = $alerts->filter(function ($alert) use ($filters) {
                return $alert->created_at >= $filters['start_date'];
            });
        }
        
        if (isset($filters['end_date'])) {
            $alerts = $alerts->filter(function ($alert) use ($filters) {
                return $alert->created_at <= $filters['end_date'];
            });
        }
        
        // Apply risk type filter
        if (isset($filters['risk_type'])) {
            $alerts = $alerts->filter(function ($alert) use ($filters) {
                return $alert->riskAssessment->risk_type->value === $filters['risk_type'];
            });
        }
        
        return $alerts->sortByDesc('created_at')->take(10)->map(function ($alert) {
            $assessment = $alert->riskAssessment;
            $client = $assessment->client;
            
            return [
                'id' => $alert->id,
                'client_id' => $client->id,
                'client_name' => $client->name,
                'risk_type' => $assessment->risk_type->value,
                'risk_type_label' => $assessment->risk_type->label(),
                'risk_level' => $assessment->risk_level->value,
                'risk_level_label' => $assessment->risk_level->label(),
                'trigger_source' => $alert->trigger_source->value,
                'trigger_source_label' => $alert->trigger_source->label(),
                'created_at' => $alert->created_at->format('Y-m-d H:i:s'),
                'is_acknowledged' => !$alert->isPending(),
                'is_escalated' => $alert->escalated,
                'is_resolved' => $alert->isResolved(),
            ];
        })->toArray();
    }
    
    /**
     * Calculate risk distribution.
     */
    private function calculateRiskDistribution(array $filters): array
    {
        $distribution = [];
        
        // Initialize counts for all risk type and level combinations
        foreach (RiskType::cases() as $riskType) {
            $typeCounts = [];
            foreach (RiskLevel::cases() as $riskLevel) {
                $typeCounts[$riskLevel->value] = 0;
            }
            $distribution[$riskType->value] = $typeCounts;
        }
        
        // Apply filters to get assessments
        $assessments = Collection::make();
        
        if (isset($filters['organization_id'])) {
            $clients = $this->clientRepository->findByOrganizationId($filters['organization_id']);
            foreach ($clients as $client) {
                $clientAssessments = $this->riskAssessmentRepository->findByClient($client, $filters);
                $assessments = $assessments->merge($clientAssessments);
            }
        } else if (isset($filters['therapist_id'])) {
            $clients = $this->clientRepository->findByTherapistId($filters['therapist_id']);
            foreach ($clients as $client) {
                $clientAssessments = $this->riskAssessmentRepository->findByClient($client, $filters);
                $assessments = $assessments->merge($clientAssessments);
            }
        } else {
            // Get all active assessments
            $clients = $this->clientRepository->findAll();
            foreach ($clients as $client) {
                $clientAssessments = $this->riskAssessmentRepository->findByClient($client, $filters);
                $assessments = $assessments->merge($clientAssessments);
            }
        }
        
        // Count assessments by risk type and level
        foreach ($assessments as $assessment) {
            $type = $assessment->risk_type->value;
            $level = $assessment->risk_level->value;
            $distribution[$type][$level]++;
        }
        
        // Format for visualization
        $result = [];
        foreach ($distribution as $type => $levels) {
            $typeData = [
                'risk_type' => $type,
                'risk_type_label' => RiskType::from($type)->label(),
                'levels' => [],
            ];
            
            foreach ($levels as $level => $count) {
                $typeData['levels'][] = [
                    'risk_level' => $level,
                    'risk_level_label' => RiskLevel::from($level)->label(),
                    'count' => $count,
                ];
            }
            
            $result[] = $typeData;
        }
        
        return $result;
    }
    
    /**
     * Calculate risk trends.
     */
    private function calculateRiskTrends(array $filters): array
    {
        $trends = [];
        
        // Set default date range if not provided
        if (!isset($filters['start_date'])) {
            $filters['start_date'] = Carbon::now()->subMonths(3);
        }
        
        if (!isset($filters['end_date'])) {
            $filters['end_date'] = Carbon::now();
        }
        
        // Get assessments for each risk type
        foreach (RiskType::cases() as $riskType) {
            // Skip if specific risk type filter is set and doesn't match
            if (isset($filters['risk_type']) && $filters['risk_type'] !== $riskType->value) {
                continue;
            }
            
            $typeTrend = [
                'risk_type' => $riskType->value,
                'risk_type_label' => $riskType->label(),
                'data_points' => [],
            ];
            
            // Group assessments by week
            $startDate = Carbon::parse($filters['start_date']);
            $endDate = Carbon::parse($filters['end_date']);
            $currentDate = $startDate->copy();
            
            while ($currentDate <= $endDate) {
                $weekStart = $currentDate->copy()->startOfWeek();
                $weekEnd = $currentDate->copy()->endOfWeek();
                
                // Get assessments for this week
                $weekAssessments = Collection::make();
                
                if (isset($filters['organization_id'])) {
                    $clients = $this->clientRepository->findByOrganizationId($filters['organization_id']);
                    foreach ($clients as $client) {
                        $clientTrend = $this->riskAssessmentService->getRiskTrend(
                            $client,
                            $riskType,
                            $weekStart,
                            $weekEnd
                        );
                        
                        foreach ($clientTrend as $point) {
                            $weekAssessments->push((object) $point);
                        }
                    }
                } else if (isset($filters['therapist_id'])) {
                    $clients = $this->clientRepository->findByTherapistId($filters['therapist_id']);
                    foreach ($clients as $client) {
                        $clientTrend = $this->riskAssessmentService->getRiskTrend(
                            $client,
                            $riskType,
                            $weekStart,
                            $weekEnd
                        );
                        
                        foreach ($clientTrend as $point) {
                            $weekAssessments->push((object) $point);
                        }
                    }
                } else {
                    // Sample a few clients for overall trend
                    $clients = $this->clientRepository->findAll()->take(10);
                    foreach ($clients as $client) {
                        $clientTrend = $this->riskAssessmentService->getRiskTrend(
                            $client,
                            $riskType,
                            $weekStart,
                            $weekEnd
                        );
                        
                        foreach ($clientTrend as $point) {
                            $weekAssessments->push((object) $point);
                        }
                    }
                }
                
                // Calculate average severity for the week
                $avgSeverity = 0;
                if ($weekAssessments->count() > 0) {
                    $avgSeverity = $weekAssessments->avg('severity');
                }
                
                $typeTrend['data_points'][] = [
                    'date' => $weekStart->format('Y-m-d'),
                    'average_severity' => $avgSeverity,
                ];
                
                $currentDate->addWeek();
            }
            
            $trends[] = $typeTrend;
        }
        
        return $trends;
    }
}
