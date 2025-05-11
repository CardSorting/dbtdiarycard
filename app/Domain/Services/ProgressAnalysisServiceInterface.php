<?php

namespace App\Domain\Services;

use App\Domain\Entities\Client;
use App\Domain\Entities\DiaryCard;
use App\Domain\Entities\ProgressAnalysis;
use App\Domain\Enums\MetricType;
use Carbon\Carbon;
use Illuminate\Support\Collection;

interface ProgressAnalysisServiceInterface
{
    /**
     * Generate a progress analysis for a client based on their diary cards.
     */
    public function generateAnalysisForClient(Client $client, ?Carbon $startDate = null, ?Carbon $endDate = null): ProgressAnalysis;
    
    /**
     * Analyze a specific diary card.
     */
    public function analyzeDiaryCard(DiaryCard $diaryCard): array;
    
    /**
     * Calculate the emotional regulation metrics for a collection of diary cards.
     */
    public function calculateEmotionalRegulationMetrics(Collection $diaryCards): array;
    
    /**
     * Calculate the urge management metrics for a collection of diary cards.
     */
    public function calculateUrgeManagementMetrics(Collection $diaryCards): array;
    
    /**
     * Calculate the behavioral metrics for a collection of diary cards.
     */
    public function calculateBehavioralMetrics(Collection $diaryCards): array;
    
    /**
     * Calculate the skills utilization metrics for a collection of diary cards.
     */
    public function calculateSkillsUtilizationMetrics(Collection $diaryCards): array;
    
    /**
     * Calculate the program engagement metrics for a collection of diary cards.
     */
    public function calculateProgramEngagementMetrics(Collection $diaryCards): array;
    
    /**
     * Estimate remaining treatment duration based on progress metrics.
     */
    public function estimateRemainingTreatmentDuration(Client $client): int;
    
    /**
     * Detect and record milestones achieved in this analysis period.
     */
    public function detectMilestones(Client $client, ProgressAnalysis $analysis, Collection $previousAnalyses): Collection;
    
    /**
     * Compare current analysis with previous to determine improvement or regression.
     */
    public function compareWithPreviousAnalysis(ProgressAnalysis $currentAnalysis, ?ProgressAnalysis $previousAnalysis): array;
    
    /**
     * Generate recommended actions based on the analysis.
     */
    public function generateRecommendedActions(ProgressAnalysis $analysis, Client $client): array;
    
    /**
     * Calculate trend data for a specific metric over time.
     */
    public function calculateMetricTrend(Client $client, MetricType $metricType, int $periods = 10): array;
    
    /**
     * Generate a summary report for a client's progress over time.
     */
    public function generateSummaryReport(Client $client, ?Carbon $startDate = null, ?Carbon $endDate = null): array;
}
