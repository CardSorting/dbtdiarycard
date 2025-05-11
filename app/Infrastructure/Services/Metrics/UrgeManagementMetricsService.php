<?php

namespace App\Infrastructure\Services\Metrics;

use App\Domain\Enums\MetricType;
use App\Domain\Services\Metrics\MetricsCalculationServiceInterface;
use App\Domain\ValueObjects\ProgressMetric;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class UrgeManagementMetricsService implements MetricsCalculationServiceInterface
{
    /**
     * Calculate the urge management metrics for a collection of diary cards.
     */
    public function calculateMetrics(Collection $diaryCards): array
    {
        $metrics = [];
        
        if ($diaryCards->isEmpty()) {
            return $metrics;
        }
        
        $urgeRatings = [];
        $urgesByDay = [];
        $highUrgeDays = [];
        
        // Collect all urge ratings
        foreach ($diaryCards as $diaryCard) {
            $week = $diaryCard->week_start_date->format('Y-m-d');
            
            foreach ($diaryCard->dailyEntries as $entry) {
                $day = $week . '-' . $entry->day_of_week->value;
                
                if (!isset($urgesByDay[$day])) {
                    $urgesByDay[$day] = [];
                }
                
                foreach ($entry->urgeRatings as $urge) {
                    $type = $urge->urge_type->value;
                    
                    if (!isset($urgeRatings[$type])) {
                        $urgeRatings[$type] = [];
                        $highUrgeDays[$type] = [];
                    }
                    
                    $urgeRatings[$type][] = $urge->rating;
                    $urgesByDay[$day][$type] = $urge->rating;
                    
                    if ($urge->isHigh()) {
                        $highUrgeDays[$type][] = $day;
                    }
                }
            }
        }
        
        // Calculate urge intensity metrics for each urge type
        foreach ($urgeRatings as $type => $ratings) {
            $avgRating = array_sum($ratings) / count($ratings);
            
            $metrics[] = new ProgressMetric(
                $avgRating,
                MetricType::URGE_INTENSITY,
                null,
                "Average intensity of $type urges"
            );
            
            // Calculate urge frequency
            $highDaysCount = count($highUrgeDays[$type]);
            $totalDaysCount = count($urgesByDay);
            $frequency = $totalDaysCount > 0 ? $highDaysCount / $totalDaysCount : 0;
            
            $metrics[] = new ProgressMetric(
                $frequency,
                MetricType::URGE_FREQUENCY,
                null,
                "Frequency of high $type urges"
            );
            
            // Calculate days between high urges
            if (count($highUrgeDays[$type]) >= 2) {
                sort($highUrgeDays[$type]);
                $daysBetween = [];
                
                for ($i = 1; $i < count($highUrgeDays[$type]); $i++) {
                    $current = new Carbon($highUrgeDays[$type][$i]);
                    $previous = new Carbon($highUrgeDays[$type][$i - 1]);
                    $daysBetween[] = $current->diffInDays($previous);
                }
                
                $avgDaysBetween = array_sum($daysBetween) / count($daysBetween);
                
                $metrics[] = new ProgressMetric(
                    $avgDaysBetween,
                    MetricType::DAYS_BETWEEN_HIGH_URGES,
                    null,
                    "Average days between high $type urges"
                );
            }
        }
        
        return $metrics;
    }
}
