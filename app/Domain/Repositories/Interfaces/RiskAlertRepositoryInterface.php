<?php

namespace App\Domain\Repositories\Interfaces;

use App\Domain\Entities\RiskAlert;
use App\Domain\Entities\RiskAssessment;
use App\Domain\Entities\User;
use Illuminate\Database\Eloquent\Collection;

interface RiskAlertRepositoryInterface
{
    /**
     * Find a risk alert by ID.
     */
    public function findById(string $id): ?RiskAlert;
    
    /**
     * Find alerts by risk assessment.
     */
    public function findByAssessment(RiskAssessment $assessment): Collection;
    
    /**
     * Find pending alerts.
     */
    public function findPendingAlerts(?array $filters = null): Collection;
    
    /**
     * Find unacknowledged escalations.
     */
    public function findUnacknowledgedEscalations(): Collection;
    
    /**
     * Find alerts assigned to a specific user.
     */
    public function findByUser(User $user): Collection;
    
    /**
     * Find alerts for a specific client.
     */
    public function findByClientId(string $clientId): Collection;
    
    /**
     * Create a new risk alert.
     */
    public function create(array $data): RiskAlert;
    
    /**
     * Update a risk alert.
     */
    public function update(RiskAlert $alert, array $data): bool;
    
    /**
     * Acknowledge an alert.
     */
    public function acknowledge(RiskAlert $alert, User $user, ?string $notes = null): bool;
    
    /**
     * Resolve an alert.
     */
    public function resolve(RiskAlert $alert, string $resolutionNotes): bool;
    
    /**
     * Escalate an alert.
     */
    public function escalate(RiskAlert $alert): bool;
}
