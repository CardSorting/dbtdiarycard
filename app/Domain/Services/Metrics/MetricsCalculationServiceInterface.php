<?php

namespace App\Domain\Services\Metrics;

use Illuminate\Support\Collection;

interface MetricsCalculationServiceInterface
{
    /**
     * Calculate metrics from a collection of diary cards.
     */
    public function calculateMetrics(Collection $diaryCards): array;
}
