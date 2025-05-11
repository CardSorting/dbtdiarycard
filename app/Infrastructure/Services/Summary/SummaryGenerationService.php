<?php

namespace App\Infrastructure\Services\Summary;

use App\Domain\Entities\Client;
use App\Domain\Entities\ProgressAnalysis;
use App\Domain\Enums\MetricType;
use App\Domain\Services\Summary\SummaryGenerationServiceInterface;

class SummaryGenerationService implements SummaryGenerationServiceInterface
{
    /**
     * Generate a summary for a progress analysis.
     */
    public function generateSummary(Client $client, ProgressAnalysis $analysis): string
    {
        $summary = "Progress Analysis for " . $client->user->name . " from " . 
            $analysis->analysis_period_start->format('Y-m-d') . " to " . 
            $analysis->analysis_period_end->format('Y-m-d') . ".\n\n";
        
        // Add risk level assessment
        $riskLevels = ['Very Low', 'Low', 'Moderate', 'High', 'Very High'];
        $riskLevel = $riskLevels[$analysis->risk_level - 1] ?? 'Unknown';
        $summary .= "Current Risk Level: $riskLevel\n";
        
        // Add estimated time remaining
        $months = ceil($analysis->estimated_remaining_treatment_days / 30);
        $summary .= "Estimated Treatment Duration Remaining: $months months\n\n";
        
        // Highlight key metrics
        $summary .= "Key Observations:\n";
        
        // Emotional regulation
        $emotionVariance = $analysis->getAverageMetricValue(MetricType::EMOTION_VARIANCE);
        if ($emotionVariance !== null) {
            $stability = $emotionVariance < 1.0 ? "good emotional stability" : "emotional instability";
            $summary .= "- Client has shown $stability (variance: " . round($emotionVariance, 2) . ")\n";
        }
        
        // Urge management
        $urgeIntensity = $analysis->getAverageMetricValue(MetricType::URGE_INTENSITY);
        if ($urgeIntensity !== null) {
            $urgeLevel = $urgeIntensity < 2.0 ? "low" : ($urgeIntensity < 4.0 ? "moderate" : "high");
            $summary .= "- Client has $urgeLevel urge intensity levels (avg: " . round($urgeIntensity, 2) . ")\n";
        }
        
        // Skill usage
        $skillEffectiveness = $analysis->getAverageMetricValue(MetricType::SKILL_EFFECTIVENESS);
        if ($skillEffectiveness !== null) {
            $effectivenessLevel = $skillEffectiveness > 5.0 ? "effective" : "moderately effective";
            $summary .= "- Client's skill use is $effectivenessLevel (rating: " . round($skillEffectiveness, 2) . ")\n";
        }
        
        // Program engagement
        $diaryCardCompletion = $analysis->getAverageMetricValue(MetricType::DIARY_CARD_COMPLETION);
        if ($diaryCardCompletion !== null) {
            $completionPercentage = round($diaryCardCompletion * 100, 0);
            $engagementLevel = $completionPercentage > 80 ? "high" : ($completionPercentage > 50 ? "moderate" : "low");
            $summary .= "- Client shows $engagementLevel program engagement ($completionPercentage% diary card completion)\n";
        }
        
        // Add a section about progress compared to previous analyses if available
        if (isset($analysis->compared_to_previous) && !empty($analysis->compared_to_previous)) {
            $summary .= "\nProgress Compared to Previous Analysis:\n";
            
            foreach ($analysis->compared_to_previous as $metricType => $change) {
                $direction = $change > 0 ? "improved" : "decreased";
                $magnitude = abs($change) < 0.5 ? "slightly" : (abs($change) < 1.5 ? "moderately" : "significantly");
                
                $summary .= "- " . str_replace('_', ' ', $metricType) . " has $magnitude $direction\n";
            }
        }
        
        // Add a section for milestones if available
        if (isset($analysis->milestones) && !empty($analysis->milestones)) {
            $summary .= "\nSignificant Milestones Achieved:\n";
            
            foreach ($analysis->milestones as $milestone) {
                $summary .= "- " . $milestone->description . "\n";
            }
        }
        
        return $summary;
    }
    
    /**
     * Generate recommended actions based on analysis results.
     */
    public function generateRecommendedActions(ProgressAnalysis $analysis, Client $client): array
    {
        $actions = [];
        
        // Risk level recommendations
        if ($analysis->risk_level >= 4) {
            $actions[] = "Schedule additional check-ins due to elevated risk level";
            $actions[] = "Review safety plan and crisis contacts";
        } elseif ($analysis->risk_level >= 3) {
            $actions[] = "Monitor risk indicators more frequently";
        }
        
        // Emotion regulation recommendations
        $emotionVariance = $analysis->getAverageMetricValue(MetricType::EMOTION_VARIANCE);
        if ($emotionVariance !== null && $emotionVariance > 2.0) {
            $actions[] = "Focus on emotion regulation skills in upcoming sessions";
            $actions[] = "Consider implementing daily mindfulness practice";
        }
        
        // Urge management recommendations
        $urgeIntensity = $analysis->getAverageMetricValue(MetricType::URGE_INTENSITY);
        if ($urgeIntensity !== null && $urgeIntensity > 3.0) {
            $actions[] = "Review and strengthen crisis survival strategies";
            $actions[] = "Implement more frequent urge tracking";
        }
        
        // Skills recommendations
        $skillEffectiveness = $analysis->getAverageMetricValue(MetricType::SKILL_EFFECTIVENESS);
        if ($skillEffectiveness !== null && $skillEffectiveness < 4.0) {
            $actions[] = "Review skill application in challenging situations";
            $actions[] = "Practice skills in session with role-playing exercises";
        }
        
        // Engagement recommendations
        $diaryCardCompletion = $analysis->getAverageMetricValue(MetricType::DIARY_CARD_COMPLETION);
        if ($diaryCardCompletion !== null && $diaryCardCompletion < 0.7) {
            $actions[] = "Address barriers to diary card completion";
            $actions[] = "Consider simplified tracking methods if needed";
        }
        
        // Treatment duration recommendations
        if ($analysis->estimated_remaining_treatment_days < 60) {
            $actions[] = "Begin discussions about transition planning and discharge";
            $actions[] = "Identify post-treatment support resources";
        }
        
        // Skill improvement recommendations
        $skillProgressionMetrics = [];
        
        foreach ($analysis->metrics_data as $metric) {
            if (($metric['metricType'] ?? '') === MetricType::SKILL_PROGRESSION->value && $metric['value'] < 0) {
                $skillProgressionMetrics[] = $metric;
            }
        }
        
        if (!empty($skillProgressionMetrics)) {
            $actions[] = "Focus on skill areas showing regression or limited progress";
        }
        
        return $actions;
    }
}
