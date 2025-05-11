<?php

namespace App\Infrastructure\Services\Risk;

use App\Domain\Entities\Client;
use App\Domain\Enums\MetricType;
use App\Domain\Repositories\Interfaces\ProgressAnalysisRepositoryInterface;
use App\Domain\Services\Risk\RiskAssessmentServiceInterface;
use App\Domain\ValueObjects\ProgressMetric;
use Illuminate\Support\Collection;

class RiskAssessmentService implements RiskAssessmentServiceInterface
{
    private ProgressAnalysisRepositoryInterface $progressAnalysisRepository;
    
    /**
     * Create a new risk assessment service instance.
     */
    public function __construct(ProgressAnalysisRepositoryInterface $progressAnalysisRepository)
    {
        $this->progressAnalysisRepository = $progressAnalysisRepository;
    }
    
    /**
     * Calculate risk level (1-5) based on metrics.
     */
    public function calculateRiskLevel(array $urgeMetrics, array $behaviorMetrics): int
    {
        $riskFactors = 0;
        
        // Check for high urges
        foreach ($urgeMetrics as $metric) {
            if ($metric->getMetricType() === MetricType::URGE_INTENSITY->value && $metric->getValue() >= 3) {
                $riskFactors++;
            }
            
            if ($metric->getMetricType() === MetricType::URGE_FREQUENCY->value && $metric->getValue() >= 0.3) {
                $riskFactors++;
            }
        }
        
        // Check for risk behaviors
        foreach ($behaviorMetrics as $metric) {
            if ($metric->getMetricType() === MetricType::RISK_BEHAVIOR_OCCURRENCE->value && $metric->getValue() > 0) {
                $riskFactors += 2; // Higher weight for actual behaviors
            }
        }
        
        // Map risk factors to risk level (1-5 scale)
        if ($riskFactors === 0) {
            return 1;
        } elseif ($riskFactors === 1) {
            return 2;
        } elseif ($riskFactors === 2) {
            return 3;
        } elseif ($riskFactors === 3) {
            return 4;
        } else {
            return 5;
        }
    }
    
    /**
     * Estimate remaining treatment duration based on client's progress and risk level.
     */
    public function estimateRemainingTreatmentDuration(Client $client, int $riskLevel): int
    {
        // Get previous analyses
        $previousAnalyses = $this->progressAnalysisRepository->getByClientId($client->id);
        
        if ($previousAnalyses->isEmpty()) {
            // No previous data, provide a default estimate
            return 180; // 6 months by default
        }
        
        // Get the most recent analysis
        $mostRecent = $previousAnalyses->first();
        
        // If risk level is high, add more time
        $baseDuration = 90; // Default 3 months
        
        if ($riskLevel >= 4) {
            $baseDuration += 90; // Add 3 months for high risk
        } elseif ($riskLevel === 3) {
            $baseDuration += 60; // Add 2 months for moderate risk
        } elseif ($riskLevel === 2) {
            $baseDuration += 30; // Add 1 month for low risk
        }
        
        // Check for progress in metrics
        $progressCount = 0;
        
        if ($previousAnalyses->count() >= 2) {
            $previous = $previousAnalyses->skip(1)->first();
            
            if ($mostRecent->indicatesProgressComparedTo($previous)) {
                $progressCount++;
            }
        }
        
        // Reduce time for progress
        $baseDuration -= ($progressCount * 15); // 15 days per progress indicator
        
        // Ensure a minimum value
        return max(30, $baseDuration); // At least 1 month
    }
    
    /**
     * Generate recommended actions based on risk level and metrics.
     */
    public function generateRecommendedActions(Client $client, int $riskLevel, array $metrics): array
    {
        $actions = [];
        
        // Risk level recommendations
        if ($riskLevel >= 4) {
            $actions[] = "Schedule additional check-ins due to elevated risk level";
            $actions[] = "Review safety plan and crisis contacts";
        } elseif ($riskLevel >= 3) {
            $actions[] = "Monitor risk indicators more frequently";
        }
        
        // Emotion regulation recommendations
        $emotionVariance = $this->getAverageValueForMetricType($metrics, MetricType::EMOTION_VARIANCE->value);
        if ($emotionVariance !== null && $emotionVariance > 2.0) {
            $actions[] = "Focus on emotion regulation skills in upcoming sessions";
            $actions[] = "Consider implementing daily mindfulness practice";
        }
        
        // Urge management recommendations
        $urgeIntensity = $this->getAverageValueForMetricType($metrics, MetricType::URGE_INTENSITY->value);
        if ($urgeIntensity !== null && $urgeIntensity > 3.0) {
            $actions[] = "Review and strengthen crisis survival strategies";
            $actions[] = "Implement more frequent urge tracking";
        }
        
        // Skills recommendations
        $skillEffectiveness = $this->getAverageValueForMetricType($metrics, MetricType::SKILL_EFFECTIVENESS->value);
        if ($skillEffectiveness !== null && $skillEffectiveness < 4.0) {
            $actions[] = "Review skill application in challenging situations";
            $actions[] = "Practice skills in session with role-playing exercises";
        }
        
        // Engagement recommendations
        $diaryCardCompletion = $this->getAverageValueForMetricType($metrics, MetricType::DIARY_CARD_COMPLETION->value);
        if ($diaryCardCompletion !== null && $diaryCardCompletion < 0.7) {
            $actions[] = "Address barriers to diary card completion";
            $actions[] = "Consider simplified tracking methods if needed";
        }
        
        // Treatment duration recommendations
        $remainingDays = $this->estimateRemainingTreatmentDuration($client, $riskLevel);
        if ($remainingDays < 60) {
            $actions[] = "Begin discussions about transition planning and discharge";
            $actions[] = "Identify post-treatment support resources";
        }
        
        return $actions;
    }
    
    /**
     * Get average value for metrics of a specific type.
     */
    private function getAverageValueForMetricType(array $metrics, string $metricType): ?float
    {
        $typeMetrics = array_filter($metrics, function($metric) use ($metricType) {
            return $metric->getMetricType() === $metricType;
        });
        
        if (empty($typeMetrics)) {
            return null;
        }
        
        $values = array_map(function($metric) {
            return $metric->getValue();
        }, $typeMetrics);
        
        return array_sum($values) / count($values);
    }
}
