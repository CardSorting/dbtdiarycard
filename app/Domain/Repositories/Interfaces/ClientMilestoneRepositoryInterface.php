<?php

namespace App\Domain\Repositories\Interfaces;

use App\Domain\Entities\ClientMilestone;
use App\Domain\Enums\MilestoneType;
use Carbon\Carbon;
use Illuminate\Support\Collection;

interface ClientMilestoneRepositoryInterface
{
    /**
     * Find a client milestone by its ID.
     */
    public function findById(string $id): ?ClientMilestone;
    
    /**
     * Get all milestones for a specific client.
     */
    public function getByClientId(string $clientId): Collection;
    
    /**
     * Get milestones of a specific type for a client.
     */
    public function getByClientIdAndType(string $clientId, MilestoneType $milestoneType): Collection;
    
    /**
     * Get the most recent milestone for a client.
     */
    public function getMostRecentForClient(string $clientId): ?ClientMilestone;
    
    /**
     * Get milestones achieved within a specific date range.
     */
    public function getByDateRange(Carbon $startDate, Carbon $endDate): Collection;
    
    /**
     * Get significant milestones for a client.
     */
    public function getSignificantMilestones(string $clientId): Collection;
    
    /**
     * Get milestones related to a specific progress analysis.
     */
    public function getByProgressAnalysisId(string $progressAnalysisId): Collection;
    
    /**
     * Save a client milestone.
     */
    public function save(ClientMilestone $clientMilestone): ClientMilestone;
    
    /**
     * Delete a client milestone.
     */
    public function delete(string $id): bool;
    
    /**
     * Get the count of milestones by type for a specific client.
     */
    public function getCountByTypeForClient(string $clientId): array;
    
    /**
     * Get clients who have achieved a specific milestone type.
     */
    public function getClientsWithMilestoneType(MilestoneType $milestoneType): Collection;
    
    /**
     * Get the trend of milestone achievements over time for a specific client.
     */
    public function getMilestoneTrendForClient(string $clientId, ?Carbon $startDate = null, ?Carbon $endDate = null): array;
    
    /**
     * Get milestone statistics for reporting purposes.
     */
    public function getMilestoneStatistics(?Carbon $startDate = null, ?Carbon $endDate = null): array;
}
