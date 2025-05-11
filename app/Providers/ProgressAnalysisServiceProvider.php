<?php

namespace App\Providers;

use App\Domain\Services\DiaryCard\DiaryCardAnalysisServiceInterface;
use App\Domain\Services\Metrics\MetricsCalculationServiceInterface;
use App\Domain\Services\Milestone\MilestoneDetectionServiceInterface;
use App\Domain\Services\ProgressAnalysisServiceInterface;
use App\Domain\Services\Risk\RiskAssessmentServiceInterface;
use App\Domain\Services\Summary\SummaryGenerationServiceInterface;
use App\Infrastructure\Services\DiaryCard\DiaryCardAnalysisService;
use App\Infrastructure\Services\Metrics\BehavioralMetricsService;
use App\Infrastructure\Services\Metrics\EmotionalRegulationMetricsService;
use App\Infrastructure\Services\Metrics\MetricsAggregatorService;
use App\Infrastructure\Services\Metrics\ProgramEngagementMetricsService;
use App\Infrastructure\Services\Metrics\SkillsUtilizationMetricsService;
use App\Infrastructure\Services\Metrics\UrgeManagementMetricsService;
use App\Infrastructure\Services\Milestone\MilestoneDetectionService;
use App\Infrastructure\Services\ProgressAnalysis\ProgressAnalysisService;
use App\Infrastructure\Services\Risk\RiskAssessmentService;
use App\Infrastructure\Services\Summary\SummaryGenerationService;
use Illuminate\Support\ServiceProvider;

class ProgressAnalysisServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Register DiaryCard Analysis Service
        $this->app->bind(DiaryCardAnalysisServiceInterface::class, DiaryCardAnalysisService::class);
        
        // Register metrics services
        $this->app->bind(EmotionalRegulationMetricsService::class);
        $this->app->bind(UrgeManagementMetricsService::class);
        $this->app->bind(BehavioralMetricsService::class);
        $this->app->bind(SkillsUtilizationMetricsService::class);
        $this->app->bind(ProgramEngagementMetricsService::class);

        // Register MetricsAggregatorService
        $this->app->bind(MetricsAggregatorService::class, function ($app) {
            return new MetricsAggregatorService(
                $app->make(EmotionalRegulationMetricsService::class),
                $app->make(UrgeManagementMetricsService::class),
                $app->make(BehavioralMetricsService::class),
                $app->make(SkillsUtilizationMetricsService::class),
                $app->make(ProgramEngagementMetricsService::class)
            );
        });
        
        // Register Milestone Detection Service
        $this->app->bind(MilestoneDetectionServiceInterface::class, MilestoneDetectionService::class);
        
        // Register Summary Generation Service
        $this->app->bind(SummaryGenerationServiceInterface::class, SummaryGenerationService::class);

        // Register Risk Assessment Service
        $this->app->bind(RiskAssessmentServiceInterface::class, RiskAssessmentService::class);

        // Register Progress Analysis Service
        $this->app->bind(ProgressAnalysisServiceInterface::class, ProgressAnalysisService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
