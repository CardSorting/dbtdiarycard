<?php

namespace App\Providers;

use App\Domain\Services\RiskAssessmentService;
use App\Infrastructure\Services\RiskAssessmentServiceImplementation;
use Illuminate\Support\ServiceProvider;

class RiskMonitoringServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Register the Risk Assessment Service
        $this->app->bind(RiskAssessmentService::class, RiskAssessmentServiceImplementation::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Listen for DiaryCard creation events to trigger risk assessment
        \App\Domain\Entities\DiaryCard::created(function (\App\Domain\Entities\DiaryCard $diaryCard) {
            try {
                $riskService = $this->app->make(RiskAssessmentService::class);
                $riskService->processNewDiaryCardEntries($diaryCard);
                
                \Illuminate\Support\Facades\Log::info("Auto-processed risk assessment for new diary card", [
                    'diary_card_id' => $diaryCard->id,
                    'client_id' => $diaryCard->client_id
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Error auto-processing risk assessment for new diary card", [
                    'diary_card_id' => $diaryCard->id,
                    'error' => $e->getMessage(),
                ]);
            }
        });
        
        // Listen for DailyEntry creation events that might affect risk
        \App\Domain\Entities\DailyEntry::created(function (\App\Domain\Entities\DailyEntry $dailyEntry) {
            try {
                $diaryCard = $dailyEntry->diaryCard;
                $riskService = $this->app->make(RiskAssessmentService::class);
                $riskService->processNewDiaryCardEntries($diaryCard);
                
                \Illuminate\Support\Facades\Log::info("Auto-processed risk assessment for updated diary card", [
                    'diary_card_id' => $diaryCard->id,
                    'daily_entry_id' => $dailyEntry->id,
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Error auto-processing risk assessment for daily entry", [
                    'daily_entry_id' => $dailyEntry->id,
                    'error' => $e->getMessage(),
                ]);
            }
        });
    }
}
