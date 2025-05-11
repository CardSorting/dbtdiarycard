<?php

namespace App\Domain\Services\Risk;

use App\Domain\Entities\Client;
use App\Domain\ValueObjects\ProgressMetric;
use Illuminate\Support\Collection;

interface RiskAssessmentServiceInterface
{
    /**
     * Calculate risk level (1-5) based on metrics.
     */
    public function calculateRiskLevel(array $urgeMetrics, array $behaviorMetrics): int;
    
    /**
     * Estimate remaining treatment duration based on client's progress and risk level.
     */
    public function estimateRemainingTreatmentDuration(Client $client, int $riskLevel): int;
    
    /**
     * Generate recommended actions based on risk level and metrics.
     */
    public function generateRecommendedActions(Client $client, int $riskLevel, array $metrics): array;
}
