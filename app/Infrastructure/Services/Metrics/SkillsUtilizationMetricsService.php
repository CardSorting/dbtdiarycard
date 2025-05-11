<?php

namespace App\Infrastructure\Services\Metrics;

use App\Domain\Enums\MetricType;
use App\Domain\Services\Metrics\MetricsCalculationServiceInterface;
use App\Domain\ValueObjects\ProgressMetric;
use Illuminate\Support\Collection;

class SkillsUtilizationMetricsService implements MetricsCalculationServiceInterface
{
    /**
     * Calculate the skills utilization metrics for a collection of diary cards.
     */
    public function calculateMetrics(Collection $diaryCards): array
    {
        $metrics = [];
        
        if ($diaryCards->isEmpty()) {
            return $metrics;
        }
        
        $skillUsage = [];
        $skillEffectiveness = [];
        $skillProgression = [];
        
        // Collect all skill usage data
        foreach ($diaryCards as $diaryCard) {
            foreach ($diaryCard->skillUseRatings as $skill) {
                $category = $skill->skill_category->value;
                $name = $skill->skill_name;
                $key = "$category:$name";
                
                if (!isset($skillUsage[$key])) {
                    $skillUsage[$key] = 0;
                    $skillEffectiveness[$key] = [];
                    $skillProgression[$key] = [];
                }
                
                if ($skill->wasUsedSuccessfully()) {
                    $skillUsage[$key]++;
                }
                
                $skillEffectiveness[$key][] = $skill->rating;
                $skillProgression[$key][] = [
                    'date' => $diaryCard->week_start_date,
                    'rating' => $skill->rating,
                ];
            }
        }
        
        // Calculate skill frequency metrics
        foreach ($skillUsage as $key => $count) {
            list($category, $name) = explode(':', $key);
            
            $metrics[] = new ProgressMetric(
                $count,
                MetricType::SKILL_USAGE_FREQUENCY,
                null,
                "Frequency of using $name ($category)"
            );
            
            // Calculate skill effectiveness
            if (!empty($skillEffectiveness[$key])) {
                $avgEffectiveness = array_sum($skillEffectiveness[$key]) / count($skillEffectiveness[$key]);
                
                $metrics[] = new ProgressMetric(
                    $avgEffectiveness,
                    MetricType::SKILL_EFFECTIVENESS,
                    null,
                    "Effectiveness of $name ($category)"
                );
            }
            
            // Calculate skill progression
            if (count($skillProgression[$key]) >= 2) {
                usort($skillProgression[$key], function ($a, $b) {
                    return $a['date']->getTimestamp() - $b['date']->getTimestamp();
                });
                
                $firstRating = $skillProgression[$key][0]['rating'];
                $lastRating = $skillProgression[$key][count($skillProgression[$key]) - 1]['rating'];
                $progression = $lastRating - $firstRating;
                
                $metrics[] = new ProgressMetric(
                    $progression,
                    MetricType::SKILL_PROGRESSION,
                    null,
                    "Progression in using $name ($category)"
                );
            }
        }
        
        return $metrics;
    }
}
