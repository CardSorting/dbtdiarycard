<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Entities\ProgressAnalysis;
use App\Domain\Entities\Client;
use App\Domain\Enums\MetricType;
use App\Domain\Repositories\Interfaces\ProgressAnalysisRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProgressAnalysisRepository implements ProgressAnalysisRepositoryInterface
{
    /**
     * Find a progress analysis by its ID.
     */
    public function findById(string $id): ?ProgressAnalysis
    {
        return ProgressAnalysis::find($id);
    }
    
    /**
     * Get all progress analyses for a specific client.
     */
    public function getByClientId(string $clientId): Collection
    {
        return ProgressAnalysis::where('client_id', $clientId)
            ->orderBy('analysis_date', 'desc')
            ->get();
    }
    
    /**
     * Get the most recent progress analysis for a client.
     */
    public function getMostRecentForClient(string $clientId): ?ProgressAnalysis
    {
        return ProgressAnalysis::where('client_id', $clientId)
            ->orderBy('analysis_date', 'desc')
            ->first();
    }
    
    /**
     * Get progress analyses for a client within a date range.
     */
    public function getByClientIdAndDateRange(string $clientId, Carbon $startDate, Carbon $endDate): Collection
    {
        return ProgressAnalysis::where('client_id', $clientId)
            ->whereBetween('analysis_date', [$startDate, $endDate])
            ->orderBy('analysis_date', 'desc')
            ->get();
    }
    
    /**
     * Get progress analyses showing improvement for a specific metric type.
     */
    public function getWithImprovementInMetric(string $clientId, MetricType $metricType): Collection
    {
        $analyses = $this->getByClientId($clientId);
        
        // This is a complex operation that depends on the structure of metrics_data
        // For now, we'll implement a simple version that just checks if the metric exists
        return $analyses->filter(function ($analysis) use ($metricType) {
            $metrics = $analysis->metrics_data ?? [];
            foreach ($metrics as $metric) {
                if (($metric['metricType'] ?? '') === $metricType->value) {
                    return true;
                }
            }
            return false;
        });
    }
    
    /**
     * Get clients who haven't had a progress analysis in the specified number of days.
     */
    public function getClientsWithoutRecentAnalysis(int $days): Collection
    {
        $cutoffDate = now()->subDays($days);
        
        return Client::whereNotIn('id', function ($query) use ($cutoffDate) {
                $query->select('client_id')
                    ->from('progress_analyses')
                    ->where('analysis_date', '>=', $cutoffDate);
            })
            ->get();
    }
    
    /**
     * Save a progress analysis.
     */
    public function save(ProgressAnalysis $progressAnalysis): ProgressAnalysis
    {
        $progressAnalysis->save();
        return $progressAnalysis;
    }
    
    /**
     * Delete a progress analysis.
     */
    public function delete(string $id): bool
    {
        $analysis = $this->findById($id);
        if (!$analysis) {
            return false;
        }
        
        return $analysis->delete();
    }
    
    /**
     * Get aggregate metrics across all clients for reporting.
     */
    public function getAggregateMetrics(MetricType $metricType, ?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $query = ProgressAnalysis::query();
        
        if ($startDate && $endDate) {
            $query->whereBetween('analysis_date', [$startDate, $endDate]);
        }
        
        $analyses = $query->get();
        
        // Calculate statistics for the specified metric type
        $metrics = [];
        $values = [];
        
        foreach ($analyses as $analysis) {
            $metricsData = $analysis->metrics_data ?? [];
            
            foreach ($metricsData as $metric) {
                if (($metric['metricType'] ?? '') === $metricType->value) {
                    $values[] = $metric['value'] ?? 0;
                    $metrics[] = $metric;
                }
            }
        }
        
        $count = count($values);
        $average = $count > 0 ? array_sum($values) / $count : 0;
        $min = $count > 0 ? min($values) : 0;
        $max = $count > 0 ? max($values) : 0;
        
        return [
            'metricType' => $metricType->value,
            'count' => $count,
            'average' => $average,
            'min' => $min,
            'max' => $max,
            'metrics' => $metrics,
        ];
    }
    
    /**
     * Get trend data for a specific client and metric type.
     */
    public function getMetricTrendForClient(string $clientId, MetricType $metricType, int $limit = 10): array
    {
        $analyses = $this->getByClientId($clientId)
            ->take($limit);
        
        $trendData = [];
        
        foreach ($analyses as $analysis) {
            $metricsData = $analysis->metrics_data ?? [];
            
            foreach ($metricsData as $metric) {
                if (($metric['metricType'] ?? '') === $metricType->value) {
                    $trendData[] = [
                        'date' => $analysis->analysis_date->format('Y-m-d'),
                        'value' => $metric['value'] ?? 0,
                        'description' => $metric['description'] ?? '',
                    ];
                    break; // Only take the first matching metric per analysis
                }
            }
        }
        
        return $trendData;
    }
    
    /**
     * Get clients with high-risk assessments.
     */
    public function getClientsWithHighRiskAssessments(): Collection
    {
        $highRiskAnalyses = ProgressAnalysis::where('risk_level', '>=', 4)
            ->orderBy('analysis_date', 'desc')
            ->get();
        
        $clientIds = $highRiskAnalyses->pluck('client_id')->unique()->values();
        
        return Client::whereIn('id', $clientIds)->get();
    }
    
    /**
     * Get clients nearing treatment completion based on progress metrics.
     */
    public function getClientsNearingCompletion(): Collection
    {
        // Clients with low estimated remaining treatment days
        $clientIds = ProgressAnalysis::where('estimated_remaining_treatment_days', '<', 30)
            ->where('estimated_remaining_treatment_days', '>', 0)
            ->orderBy('analysis_date', 'desc')
            ->pluck('client_id')
            ->unique()
            ->values();
        
        return Client::whereIn('id', $clientIds)->get();
    }
}
