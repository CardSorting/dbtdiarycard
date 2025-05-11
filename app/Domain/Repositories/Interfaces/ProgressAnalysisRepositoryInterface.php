<?php

namespace App\Domain\Repositories\Interfaces;

use App\Domain\Entities\Client;
use App\Domain\Entities\ProgressAnalysis;
use App\Domain\Enums\MetricType;
use Carbon\Carbon;
use Illuminate\Support\Collection;

interface ProgressAnalysisRepositoryInterface
{
    /**
     * Find a progress analysis by its ID.
     */
    public function findById(string $id): ?ProgressAnalysis;
    
    /**
     * Get all progress analyses for a specific client.
     */
    public function getByClientId(string $clientId): Collection;
    
    /**
     * Get the most recent progress analysis for a client.
     */
    public function getMostRecentForClient(string $clientId): ?ProgressAnalysis;
    
    /**
     * Get progress analyses for a client within a date range.
     */
    public function getByClientIdAndDateRange(string $clientId, Carbon $startDate, Carbon $endDate): Collection;
    
    /**
     * Get progress analyses showing improvement for a specific metric type.
     */
    public function getWithImprovementInMetric(string $clientId, MetricType $metricType): Collection;
    
    /**
     * Get clients who haven't had a progress analysis in the specified number of days.
     */
    public function getClientsWithoutRecentAnalysis(int $days): Collection;
    
    /**
     * Save a progress analysis.
     */
    public function save(ProgressAnalysis $progressAnalysis): ProgressAnalysis;
    
    /**
     * Delete a progress analysis.
     */
    public function delete(string $id): bool;
    
    /**
     * Get aggregate metrics across all clients for reporting.
     */
    public function getAggregateMetrics(MetricType $metricType, ?Carbon $startDate = null, ?Carbon $endDate = null): array;
    
    /**
     * Get trend data for a specific client and metric type.
     */
    public function getMetricTrendForClient(string $clientId, MetricType $metricType, int $limit = 10): array;
    
    /**
     * Get clients with high-risk assessments.
     */
    public function getClientsWithHighRiskAssessments(): Collection;
    
    /**
     * Get clients nearing treatment completion based on progress metrics.
     */
    public function getClientsNearingCompletion(): Collection;
}
