<?php

namespace App\Infrastructure\Services\Milestone;

use App\Domain\Entities\Client;
use App\Domain\Entities\ProgressAnalysis;
use App\Domain\Enums\MetricType;
use App\Domain\Enums\MilestoneType;
use App\Domain\Services\Milestone\MilestoneDetectionServiceInterface;
use App\Domain\Services\MilestoneServiceInterface;
use Illuminate\Support\Collection;

class MilestoneDetectionService implements MilestoneDetectionServiceInterface
{
    private MilestoneServiceInterface $milestoneService;
    
    /**
     * Create a new milestone detection service instance.
     */
    public function __construct(MilestoneServiceInterface $milestoneService)
    {
        $this->milestoneService = $milestoneService;
    }
    
    /**
     * Detect and record milestones achieved in this analysis period.
     */
    public function detectMilestones(Client $client, ProgressAnalysis $analysis, Collection $previousAnalyses): Collection
    {
        $milestones = collect();
        
        // Check for emotional regulation milestones
        $this->detectEmotionalRegulationMilestones($client, $analysis, $previousAnalyses, $milestones);
        
        // Check for urge management milestones
        $this->detectUrgeManagementMilestones($client, $analysis, $previousAnalyses, $milestones);
        
        // Check for behavioral change milestones
        $this->detectBehavioralChangeMilestones($client, $analysis, $previousAnalyses, $milestones);
        
        // Check for skills utilization milestones
        $this->detectSkillsUtilizationMilestones($client, $analysis, $previousAnalyses, $milestones);
        
        // Check for program engagement milestones
        $this->detectProgramEngagementMilestones($client, $analysis, $previousAnalyses, $milestones);
        
        return $milestones;
    }
    
    /**
     * Detect emotional regulation milestones.
     */
    private function detectEmotionalRegulationMilestones(Client $client, ProgressAnalysis $analysis, Collection $previousAnalyses, Collection $milestones): void
    {
        // Check for emotion stability achievement
        $stabilityMetric = $analysis->getAverageMetricValue(MetricType::EMOTION_VARIANCE);
        if ($stabilityMetric !== null && $stabilityMetric < 1.0) {
            // Low variance indicates stability
            $milestone = $this->milestoneService->createMilestone(
                $client,
                MilestoneType::EMOTION_STABILITY_ACHIEVED,
                $analysis,
                'Client has achieved stable emotional regulation with low day-to-day variance'
            );
            
            $milestones->push($milestone);
        }
    }
    
    /**
     * Detect urge management milestones.
     */
    private function detectUrgeManagementMilestones(Client $client, ProgressAnalysis $analysis, Collection $previousAnalyses, Collection $milestones): void
    {
        // Check for self-harm urge reduction
        $selfHarmMetric = null;
        
        foreach ($analysis->metrics_data as $metric) {
            if (($metric['metricType'] ?? '') === MetricType::URGE_INTENSITY->value && 
                strpos($metric['description'] ?? '', 'self_harm') !== false) {
                $selfHarmMetric = $metric;
                break;
            }
        }
        
        if ($selfHarmMetric && $selfHarmMetric['value'] < 2.0) {
            $milestone = $this->milestoneService->createMilestone(
                $client,
                MilestoneType::SELF_HARM_URGE_REDUCED,
                $analysis,
                'Client has achieved significant reduction in self-harm urges'
            );
            
            $milestones->push($milestone);
        }
        
        // Check for suicide urge reduction
        $suicideMetric = null;
        
        foreach ($analysis->metrics_data as $metric) {
            if (($metric['metricType'] ?? '') === MetricType::URGE_INTENSITY->value && 
                strpos($metric['description'] ?? '', 'suicide') !== false) {
                $suicideMetric = $metric;
                break;
            }
        }
        
        if ($suicideMetric && $suicideMetric['value'] < 2.0) {
            $milestone = $this->milestoneService->createMilestone(
                $client,
                MilestoneType::SUICIDE_URGE_REDUCED,
                $analysis,
                'Client has achieved significant reduction in suicidal urges'
            );
            
            $milestones->push($milestone);
        }
    }
    
    /**
     * Detect behavioral change milestones.
     */
    private function detectBehavioralChangeMilestones(Client $client, ProgressAnalysis $analysis, Collection $previousAnalyses, Collection $milestones): void
    {
        // Check for self-harm free period
        if ($previousAnalyses->isNotEmpty() && $previousAnalyses->count() >= 3) {
            // Check if no self-harm behaviors were recorded in the last 3 analyses
            $selfHarmFree = true;
            
            foreach ($previousAnalyses->take(3) as $prevAnalysis) {
                foreach ($prevAnalysis->metrics_data as $metric) {
                    if (($metric['metricType'] ?? '') === MetricType::RISK_BEHAVIOR_OCCURRENCE->value && 
                        strpos($metric['description'] ?? '', 'self_harm') !== false &&
                        $metric['value'] > 0) {
                        $selfHarmFree = false;
                        break;
                    }
                }
                
                if (!$selfHarmFree) {
                    break;
                }
            }
            
            if ($selfHarmFree) {
                $milestone = $this->milestoneService->createMilestone(
                    $client,
                    MilestoneType::SELF_HARM_FREE_PERIOD,
                    $analysis,
                    'Client has achieved a significant period without self-harm behaviors'
                );
                
                $milestones->push($milestone);
            }
        }
        
        // Check for substance use free period
        if ($previousAnalyses->isNotEmpty() && $previousAnalyses->count() >= 3) {
            $substanceFree = true;
            
            foreach ($previousAnalyses->take(3) as $prevAnalysis) {
                foreach ($prevAnalysis->metrics_data as $metric) {
                    if (($metric['metricType'] ?? '') === MetricType::RISK_BEHAVIOR_OCCURRENCE->value && 
                        strpos($metric['description'] ?? '', 'substance_') !== false &&
                        $metric['value'] > 0) {
                        $substanceFree = false;
                        break;
                    }
                }
                
                if (!$substanceFree) {
                    break;
                }
            }
            
            if ($substanceFree) {
                $milestone = $this->milestoneService->createMilestone(
                    $client,
                    MilestoneType::SUBSTANCE_FREE_PERIOD,
                    $analysis,
                    'Client has achieved a significant period without substance use'
                );
                
                $milestones->push($milestone);
            }
        }
    }
    
    /**
     * Detect skills utilization milestones.
     */
    private function detectSkillsUtilizationMilestones(Client $client, ProgressAnalysis $analysis, Collection $previousAnalyses, Collection $milestones): void
    {
        // Check for skill proficiency achievement
        $skillEffectivenessMetrics = [];
        
        foreach ($analysis->metrics_data as $metric) {
            if (($metric['metricType'] ?? '') === MetricType::SKILL_EFFECTIVENESS->value) {
                $skillEffectivenessMetrics[] = $metric;
            }
        }
        
        $highEffectivenessCount = 0;
        
        foreach ($skillEffectivenessMetrics as $metric) {
            if ($metric['value'] >= 6.0) { // High effectiveness threshold
                $highEffectivenessCount++;
            }
        }
        
        // If client has high effectiveness in multiple skills, create a milestone
        if ($highEffectivenessCount >= 3) {
            $milestone = $this->milestoneService->createMilestone(
                $client,
                MilestoneType::SKILL_PROFICIENCY_ACHIEVED,
                $analysis,
                'Client has achieved proficiency in multiple DBT skills'
            );
            
            $milestones->push($milestone);
        }
        
        // Check for skill usage frequency
        $skillUsageMetrics = [];
        
        foreach ($analysis->metrics_data as $metric) {
            if (($metric['metricType'] ?? '') === MetricType::SKILL_USAGE_FREQUENCY->value) {
                $skillUsageMetrics[] = $metric;
            }
        }
        
        $totalUsageCount = 0;
        
        foreach ($skillUsageMetrics as $metric) {
            $totalUsageCount += $metric['value'];
        }
        
        // If client is using skills frequently, create a milestone
        if ($totalUsageCount >= 20) { // Frequent usage threshold
            $milestone = $this->milestoneService->createMilestone(
                $client,
                MilestoneType::CONSISTENT_SKILL_USAGE,
                $analysis,
                'Client is consistently using DBT skills in daily life'
            );
            
            $milestones->push($milestone);
        }
    }
    
    /**
     * Detect program engagement milestones.
     */
    private function detectProgramEngagementMilestones(Client $client, ProgressAnalysis $analysis, Collection $previousAnalyses, Collection $milestones): void
    {
        // Check for high diary card completion
        $completionMetric = null;
        
        foreach ($analysis->metrics_data as $metric) {
            if (($metric['metricType'] ?? '') === MetricType::DIARY_CARD_COMPLETION->value) {
                $completionMetric = $metric;
                break;
            }
        }
        
        if ($completionMetric && $completionMetric['value'] >= 0.9) { // 90% completion threshold
            $milestone = $this->milestoneService->createMilestone(
                $client,
                MilestoneType::HIGH_PROGRAM_ENGAGEMENT,
                $analysis,
                'Client has demonstrated excellent program engagement through consistent diary card completion'
            );
            
            $milestones->push($milestone);
        }
        
        // Check for consistent progress over time
        if ($previousAnalyses->count() >= 3) {
            $consistentProgress = true;
            $previousRisk = null;
            
            foreach ($previousAnalyses->take(3) as $prevAnalysis) {
                if ($previousRisk !== null && $prevAnalysis->risk_level >= $previousRisk) {
                    $consistentProgress = false;
                    break;
                }
                
                $previousRisk = $prevAnalysis->risk_level;
            }
            
            if ($consistentProgress) {
                $milestone = $this->milestoneService->createMilestone(
                    $client,
                    MilestoneType::CONSISTENT_PROGRESS,
                    $analysis,
                    'Client has demonstrated consistent progress over multiple assessment periods'
                );
                
                $milestones->push($milestone);
            }
        }
    }
}
