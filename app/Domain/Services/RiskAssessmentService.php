<?php

namespace App\Domain\Services;

use App\Domain\Entities\Client;
use App\Domain\Entities\DiaryCard;
use App\Domain\Entities\RiskAssessment;
use App\Domain\Enums\RiskType;
use Illuminate\Database\Eloquent\Collection;

interface RiskAssessmentService
{
    /**
     * Assess all risk types from a diary card.
     */
    public function assessRiskFromDiaryCard(DiaryCard $diaryCard): array;

    /**
     * Generate an overall risk assessment based on individual risk assessments.
     */
    public function generateOverallRiskAssessment(Client $client, array $individualAssessments): RiskAssessment;

    /**
     * Assess emotional risk for a client based on emotion ratings.
     */
    public function assessEmotionalRisk(Client $client, Collection $emotionRatings): RiskAssessment;

    /**
     * Assess self-harm risk for a client based on urge ratings and actions.
     */
    public function assessSelfHarmRisk(Client $client, Collection $urgeRatings, Collection $actions): RiskAssessment;

    /**
     * Assess suicide risk for a client based on urge ratings and actions.
     */
    public function assessSuicideRisk(Client $client, Collection $urgeRatings, Collection $actions): RiskAssessment;

    /**
     * Assess substance use risk for a client based on urge ratings and substance use records.
     */
    public function assessSubstanceRisk(Client $client, Collection $urgeRatings, Collection $substanceUses): RiskAssessment;

    /**
     * Calculate the risk level from a normalized risk score.
     */
    public function calculateRiskLevel(float $normalizedScore): \App\Domain\Enums\RiskLevel;

    /**
     * Get historical risk trend for a client over a specific period.
     */
    public function getRiskTrend(Client $client, RiskType $riskType, \DateTimeInterface $startDate, \DateTimeInterface $endDate): array;
    
    /**
     * Find clients that need immediate attention based on their risk assessments.
     */
    public function findClientsNeedingImmediateAttention(): Collection;
    
    /**
     * Process new diary card entries to detect risk changes.
     */
    public function processNewDiaryCardEntries(DiaryCard $diaryCard): void;
}
