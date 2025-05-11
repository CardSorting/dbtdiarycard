<?php

namespace App\Infrastructure\Services\Metrics;

use App\Domain\Enums\MetricType;
use App\Domain\Services\Metrics\MetricsCalculationServiceInterface;
use App\Domain\ValueObjects\ProgressMetric;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BehavioralMetricsService implements MetricsCalculationServiceInterface
{
    /**
     * Calculate the behavioral metrics for a collection of diary cards.
     */
    public function calculateMetrics(Collection $diaryCards): array
    {
        $metrics = [];
        
        if ($diaryCards->isEmpty()) {
            return $metrics;
        }
        
        $behaviorOccurrences = [];
        $behaviorDates = [];
        
        // Collect all behavior occurrences
        foreach ($diaryCards as $diaryCard) {
            $week = $diaryCard->week_start_date->format('Y-m-d');
            
            foreach ($diaryCard->dailyEntries as $entry) {
                $day = $week . '-' . $entry->day_of_week->value;
                $date = Carbon::parse($day);
                
                foreach ($entry->actionRecords as $action) {
                    $type = $action->action_type->value;
                    
                    if (!isset($behaviorOccurrences[$type])) {
                        $behaviorOccurrences[$type] = 0;
                        $behaviorDates[$type] = [];
                    }
                    
                    if ($action->occurred) {
                        $behaviorOccurrences[$type] += $action->count ?? 1;
                        $behaviorDates[$type][] = $date;
                    }
                }
                
                foreach ($entry->substanceUseRecords as $substance) {
                    $type = 'substance_' . $substance->substance_type->value;
                    
                    if (!isset($behaviorOccurrences[$type])) {
                        $behaviorOccurrences[$type] = 0;
                        $behaviorDates[$type] = [];
                    }
                    
                    if (!empty($substance->details)) {
                        $behaviorOccurrences[$type]++;
                        $behaviorDates[$type][] = $date;
                    }
                }
            }
        }
        
        // Calculate behavior occurrence metrics
        foreach ($behaviorOccurrences as $type => $count) {
            $metrics[] = new ProgressMetric(
                $count,
                MetricType::RISK_BEHAVIOR_OCCURRENCE,
                null,
                "Total occurrences of $type"
            );
            
            // Calculate days between risk behaviors
            if (count($behaviorDates[$type]) >= 2) {
                sort($behaviorDates[$type]);
                $daysBetween = [];
                
                for ($i = 1; $i < count($behaviorDates[$type]); $i++) {
                    $daysBetween[] = $behaviorDates[$type][$i]->diffInDays($behaviorDates[$type][$i - 1]);
                }
                
                $avgDaysBetween = array_sum($daysBetween) / count($daysBetween);
                
                $metrics[] = new ProgressMetric(
                    $avgDaysBetween,
                    MetricType::DAYS_BETWEEN_RISK_BEHAVIORS,
                    null,
                    "Average days between $type incidents"
                );
            }
        }
        
        return $metrics;
    }
}
