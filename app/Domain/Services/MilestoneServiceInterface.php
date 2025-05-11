<?php

namespace App\Domain\Services;

use App\Domain\Entities\Client;
use App\Domain\Entities\ClientMilestone;
use App\Domain\Entities\ProgressAnalysis;
use App\Domain\Enums\MilestoneType;
use Carbon\Carbon;
use Illuminate\Support\Collection;

interface MilestoneServiceInterface
{
    /**
     * Create a new milestone for a client.
     */
    public function createMilestone(
        Client $client, 
        MilestoneType $milestoneType, 
        ?ProgressAnalysis $progressAnalysis = null,
        ?string $description = null
    ): ClientMilestone;
    
    /**
     * Check if a client has achieved a specific milestone.
     */
    public function hasAchievedMilestone(Client $client, MilestoneType $milestoneType): bool;
    
    /**
     * Get all milestones achieved by a client.
     */
    public function getClientMilestones(Client $client): Collection;
    
    /**
     * Get milestones achieved by a client in a specific date range.
     */
    public function getClientMilestonesByDateRange(
        Client $client, 
        Carbon $startDate, 
        Carbon $endDate
    ): Collection;
    
    /**
     * Get significant milestones for a client.
     */
    public function getSignificantMilestones(Client $client): Collection;
    
    /**
     * Check if client meets criteria for a specific milestone.
     */
    public function checkMilestoneEligibility(Client $client, MilestoneType $milestoneType): bool;
    
    /**
     * Generate a report of milestones for a client.
     */
    public function generateMilestoneReport(Client $client): array;
    
    /**
     * Calculate progress towards a specific milestone.
     */
    public function calculateMilestoneProgress(Client $client, MilestoneType $milestoneType): float;
    
    /**
     * Get the next predicted milestones for a client based on current progress.
     */
    public function predictNextMilestones(Client $client): Collection;
    
    /**
     * Get milestone achievement rates across clients for a specific milestone type.
     */
    public function getMilestoneAchievementRates(MilestoneType $milestoneType): array;
    
    /**
     * Verify a milestone with supporting evidence.
     */
    public function verifyMilestone(
        ClientMilestone $milestone, 
        string $userId, 
        array $evidence = []
    ): ClientMilestone;
    
    /**
     * Get milestone progression path for treatment planning.
     */
    public function getMilestoneProgressionPath(Client $client): array;
}
