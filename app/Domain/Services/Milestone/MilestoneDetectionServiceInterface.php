<?php

namespace App\Domain\Services\Milestone;

use App\Domain\Entities\Client;
use App\Domain\Entities\ProgressAnalysis;
use Illuminate\Support\Collection;

interface MilestoneDetectionServiceInterface
{
    /**
     * Detect and record milestones achieved in this analysis period.
     */
    public function detectMilestones(Client $client, ProgressAnalysis $analysis, Collection $previousAnalyses): Collection;
}
