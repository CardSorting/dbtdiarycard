<?php

namespace App\Infrastructure\Services\Metrics;

use App\Domain\Enums\MetricType;
use App\Domain\Services\Metrics\MetricsCalculationServiceInterface;
use App\Domain\ValueObjects\ProgressMetric;
use Illuminate\Support\Collection;

class EmotionalRegulationMetricsService implements MetricsCalculationServiceInterface
{
    /**
     * Calculate the emotional regulation metrics for a collection of diary cards.
     */
    public function calculateMetrics(Collection $diaryCards): array
    {
        $metrics = [];
        
        if ($diaryCards->isEmpty()) {
            return $metrics;
        }
        
        $emotionRatings = [];
        $emotionsByDay = [];
        
        // Collect all emotion ratings
        foreach ($diaryCards as $diaryCard) {
            foreach ($diaryCard->dailyEntries as $entry) {
                $day = $entry->day_of_week->value;
                
                if (!isset($emotionsByDay[$day])) {
                    $emotionsByDay[$day] = [];
                }
                
                foreach ($entry->emotionRatings as $emotion) {
                    $type = $emotion->emotion_type->value;
                    
                    if (!isset($emotionRatings[$type])) {
                        $emotionRatings[$type] = [];
                    }
                    
                    $emotionRatings[$type][] = $emotion->rating;
                    $emotionsByDay[$day][$type] = $emotion->rating;
                }
            }
        }
        
        // Calculate emotion intensity metrics for each emotion type
        foreach ($emotionRatings as $type => $ratings) {
            $avgRating = array_sum($ratings) / count($ratings);
            
            $metrics[] = new ProgressMetric(
                $avgRating,
                MetricType::EMOTION_INTENSITY,
                null,
                "Average intensity of $type emotions"
            );
        }
        
        // Calculate negative emotion reduction
        $negativeEmotions = ['anger', 'shame', 'guilt', 'sadness', 'fear'];
        $negativeRatings = [];
        
        foreach ($negativeEmotions as $emotion) {
            if (isset($emotionRatings[$emotion])) {
                $negativeRatings = array_merge($negativeRatings, $emotionRatings[$emotion]);
            }
        }
        
        if (!empty($negativeRatings)) {
            $avgNegative = array_sum($negativeRatings) / count($negativeRatings);
            
            $metrics[] = new ProgressMetric(
                $avgNegative,
                MetricType::NEGATIVE_EMOTION_REDUCTION,
                null,
                "Average intensity of negative emotions"
            );
        }
        
        // Calculate positive emotion increase
        $positiveEmotions = ['joy', 'peace', 'love'];
        $positiveRatings = [];
        
        foreach ($positiveEmotions as $emotion) {
            if (isset($emotionRatings[$emotion])) {
                $positiveRatings = array_merge($positiveRatings, $emotionRatings[$emotion]);
            }
        }
        
        if (!empty($positiveRatings)) {
            $avgPositive = array_sum($positiveRatings) / count($positiveRatings);
            
            $metrics[] = new ProgressMetric(
                $avgPositive,
                MetricType::POSITIVE_EMOTION_INCREASE,
                null,
                "Average intensity of positive emotions"
            );
        }
        
        // Calculate emotion variance (day-to-day stability)
        $emotionVariances = [];
        
        foreach ($emotionRatings as $type => $ratings) {
            if (count($ratings) >= 2) {
                // Calculate variance
                $mean = array_sum($ratings) / count($ratings);
                $variance = 0;
                
                foreach ($ratings as $rating) {
                    $variance += pow($rating - $mean, 2);
                }
                
                $variance /= count($ratings);
                $emotionVariances[$type] = $variance;
            }
        }
        
        if (!empty($emotionVariances)) {
            $avgVariance = array_sum(array_values($emotionVariances)) / count($emotionVariances);
            
            $metrics[] = new ProgressMetric(
                $avgVariance,
                MetricType::EMOTION_VARIANCE,
                null,
                "Average emotional stability (lower is better)"
            );
        }
        
        return $metrics;
    }
}
