<?php

namespace App\Domain\Services\Summary;

use App\Domain\Entities\Client;
use App\Domain\Entities\ProgressAnalysis;

interface SummaryGenerationServiceInterface
{
    /**
     * Generate a summary for a progress analysis.
     */
    public function generateSummary(Client $client, ProgressAnalysis $analysis): string;

    /**
     * Generate recommended actions based on analysis results.
     */
    public function generateRecommendedActions(ProgressAnalysis $analysis, Client $client): array;
}
