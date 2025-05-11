<?php

namespace App\Infrastructure\Services\Metrics;

use App\Domain\Services\Metrics\MetricsCalculationServiceInterface;
use Illuminate\Support\Collection;

class MetricsAggregatorService 
{
    private array $metricServices;
    
    /**
     * Create a new metrics aggregator service with all specialized metrics services.
     */
    public function __construct(
        EmotionalRegulationMetricsService $emotionalRegulationMetrics,
        UrgeManagementMetricsService $urgeManagementMetrics,
        BehavioralMetricsService $behavioralMetrics,
        SkillsUtilizationMetricsService $skillsUtilizationMetrics,
        ProgramEngagementMetricsService $programEngagementMetrics
    ) {
        $this->metricServices = [
            $emotionalRegulationMetrics,
            $urgeManagementMetrics,
            $behavioralMetrics,
            $skillsUtilizationMetrics,
            $programEngagementMetrics
        ];
    }
    
    /**
     * Add a new metrics service.
     */
    public function addMetricsService(MetricsCalculationServiceInterface $service): void
    {
        $this->metricServices[] = $service;
    }
    
    /**
     * Calculate all metrics using all registered metrics services.
     */
    public function calculateAllMetrics(Collection $diaryCards): array
    {
        $allMetrics = [];
        
        foreach ($this->metricServices as $service) {
            $metrics = $service->calculateMetrics($diaryCards);
            $allMetrics = array_merge($allMetrics, $metrics);
        }
        
        return $allMetrics;
    }
    
    /**
     * Get metrics of specific types from the calculated metrics.
     */
    public function getMetricsByType(array $metrics, string $metricType): array
    {
        return array_filter($metrics, function($metric) use ($metricType) {
            return $metric->getMetricType() === $metricType;
        });
    }
    
    /**
     * Get average value for metrics of a specific type.
     */
    public function getAverageValueForMetricType(array $metrics, string $metricType): ?float
    {
        $typeMetrics = $this->getMetricsByType($metrics, $metricType);
        
        if (empty($typeMetrics)) {
            return null;
        }
        
        $values = array_map(function($metric) {
            return $metric->getValue();
        }, $typeMetrics);
        
        return array_sum($values) / count($values);
    }
}
