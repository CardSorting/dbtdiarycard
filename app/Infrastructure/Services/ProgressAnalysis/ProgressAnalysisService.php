<?php

namespace App\Infrastructure\Services\ProgressAnalysis;

use App\Domain\Entities\Client;
use App\Domain\Entities\DiaryCard;
use App\Domain\Entities\ProgressAnalysis;
use App\Domain\Repositories\Interfaces\ProgressAnalysisRepositoryInterface;
use App\Domain\Services\DiaryCard\DiaryCardAnalysisServiceInterface;
use App\Domain\Services\Milestone\MilestoneDetectionServiceInterface;
use App\Domain\Services\ProgressAnalysisServiceInterface;
use App\Domain\Services\Risk\RiskAssessmentServiceInterface;
use App\Domain\Services\Summary\SummaryGenerationServiceInterface;
use App\Infrastructure\Services\Metrics\MetricsAggregatorService;
use Carbon\Carbon;

class ProgressAnalysisService implements ProgressAnalysisServiceInterface
{
    private ProgressAnalysisRepositoryInterface $progressAnalysisRepository;
    private MetricsAggregatorService $metricsAggregator;
    private RiskAssessmentServiceInterface $riskAssessmentService;
    private MilestoneDetectionServiceInterface $milestoneDetectionService;
    private SummaryGenerationServiceInterface $summaryGenerationService;
    private DiaryCardAnalysisServiceInterface $diaryCardAnalysisService;
    
    /**
     * Create a new service instance.
     */
    public function __construct(
        ProgressAnalysisRepositoryInterface $progressAnalysisRepository,
        MetricsAggregatorService $metricsAggregator,
        RiskAssessmentServiceInterface $riskAssessmentService,
        MilestoneDetectionServiceInterface $milestoneDetectionService,
        SummaryGenerationServiceInterface $summaryGenerationService,
        DiaryCardAnalysisServiceInterface $diaryCardAnalysisService
    ) {
        $this->progressAnalysisRepository = $progressAnalysisRepository;
        $this->metricsAggregator = $metricsAggregator;
        $this->riskAssessmentService = $riskAssessmentService;
        $this->milestoneDetectionService = $milestoneDetectionService;
        $this->summaryGenerationService = $summaryGenerationService;
        $this->diaryCardAnalysisService = $diaryCardAnalysisService;
    }
    
    /**
     * Generate a progress analysis for a client based on their diary cards.
     */
    public function generateAnalysisForClient(Client $client, ?Carbon $startDate = null, ?Carbon $endDate = null): ProgressAnalysis
    {
        $startDate = $startDate ?? Carbon::now()->subDays(30);
        $endDate = $endDate ?? Carbon::now();
        
        // Retrieve diary cards for the specified period
        $diaryCards = $client->diaryCards()
            ->whereBetween('week_start_date', [$startDate, $endDate])
            ->get();
        
        // Create a new progress analysis
        $analysis = new ProgressAnalysis();
        $analysis->client_id = $client->id;
        $analysis->analysis_date = Carbon::now();
        $analysis->analysis_period_start = $startDate;
        $analysis->analysis_period_end = $endDate;
        $analysis->metrics_data = [];
        
        // Calculate metrics using the aggregator
        $allMetrics = $this->metricsAggregator->calculateAllMetrics($diaryCards);
        
        // Add all metrics to the analysis
        foreach ($allMetrics as $metric) {
            $analysis->addMetric($metric);
        }
        
        // Get urge management and behavioral metrics for risk assessment
        $urgeMetrics = $this->metricsAggregator->getMetricsByType($allMetrics, 'URGE_INTENSITY');
        $urgeMetrics = array_merge($urgeMetrics, $this->metricsAggregator->getMetricsByType($allMetrics, 'URGE_FREQUENCY'));
        $behaviorMetrics = $this->metricsAggregator->getMetricsByType($allMetrics, 'RISK_BEHAVIOR_OCCURRENCE');
        
        // Calculate risk level
        $analysis->risk_level = $this->riskAssessmentService->calculateRiskLevel($urgeMetrics, $behaviorMetrics);
        
        // Estimate remaining treatment duration
        $analysis->estimated_remaining_treatment_days = $this->riskAssessmentService->estimateRemainingTreatmentDuration(
            $client, 
            $analysis->risk_level
        );
        
        // Generate summary
        $analysis->summary = $this->summaryGenerationService->generateSummary($client, $analysis);
        
        // Generate recommended actions
        $analysis->recommended_actions = $this->riskAssessmentService->generateRecommendedActions(
            $client, 
            $analysis->risk_level, 
            $allMetrics
        );
        
        // Get previous analyses for comparison
        $previousAnalyses = $this->progressAnalysisRepository->getByClientId($client->id);
        
        // Detect milestones
        $milestones = $this->milestoneDetectionService->detectMilestones($client, $analysis, $previousAnalyses);
        
        // Save the analysis to the repository
        $this->progressAnalysisRepository->save($analysis);
        
        return $analysis;
    }
    
    /**
     * Analyze a specific diary card.
     */
    public function analyzeDiaryCard(DiaryCard $diaryCard): array
    {
        return $this->diaryCardAnalysisService->analyzeDiaryCard($diaryCard);
    }
}
