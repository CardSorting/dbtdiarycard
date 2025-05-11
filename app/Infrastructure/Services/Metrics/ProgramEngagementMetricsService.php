<?php

namespace App\Infrastructure\Services\Metrics;

use App\Domain\Enums\MetricType;
use App\Domain\Services\Metrics\MetricsCalculationServiceInterface;
use App\Domain\ValueObjects\ProgressMetric;
use Illuminate\Support\Collection;

class ProgramEngagementMetricsService implements MetricsCalculationServiceInterface
{
    /**
     * Calculate the program engagement metrics for a collection of diary cards.
     */
    public function calculateMetrics(Collection $diaryCards): array
    {
        $metrics = [];
        
        if ($diaryCards->isEmpty()) {
            return $metrics;
        }
        
        // Calculate diary card completion rate
        $completionRate = $this->calculateDiaryCardCompletionRate($diaryCards);
        
        $metrics[] = new ProgressMetric(
            $completionRate,
            MetricType::DIARY_CARD_COMPLETION,
            null,
            "Diary card completion rate"
        );
        
        // Additional engagement metrics such as attendance can be added here
        // For example, if we have attendance data:
        
        // $attendanceRate = $this->calculateAttendanceRate($client);
        // $metrics[] = new ProgressMetric(
        //     $attendanceRate,
        //     MetricType::ATTENDANCE_RATE,
        //     null,
        //     "Session attendance rate"
        // );
        
        return $metrics;
    }
    
    /**
     * Calculate diary card completion rate.
     */
    private function calculateDiaryCardCompletionRate(Collection $diaryCards): float
    {
        $totalEntries = 0;
        $filledEntries = 0;
        
        foreach ($diaryCards as $diaryCard) {
            // Each diary card should have 7 daily entries (one for each day of the week)
            $totalEntries += 7;
            $filledEntries += $diaryCard->dailyEntries->count();
        }
        
        return $totalEntries > 0 ? $filledEntries / $totalEntries : 0;
    }
}
