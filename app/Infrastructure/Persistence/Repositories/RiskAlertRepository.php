<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Entities\RiskAlert;
use App\Domain\Entities\RiskAssessment;
use App\Domain\Entities\User;
use App\Domain\Repositories\Interfaces\RiskAlertRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class RiskAlertRepository implements RiskAlertRepositoryInterface
{
    /**
     * Find a risk alert by ID.
     */
    public function findById(string $id): ?RiskAlert
    {
        return RiskAlert::find($id);
    }
    
    /**
     * Find alerts by risk assessment.
     */
    public function findByAssessment(RiskAssessment $assessment): Collection
    {
        return RiskAlert::where('risk_assessment_id', $assessment->id)
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    /**
     * Find pending alerts.
     */
    public function findPendingAlerts(?array $filters = null): Collection
    {
        $query = RiskAlert::whereNull('acknowledged_at')
            ->orWhere(function ($query) {
                $query->where('escalated', true)
                    ->whereNull('resolved_at');
            });
            
        if ($filters) {
            if (isset($filters['escalated'])) {
                $query->where('escalated', $filters['escalated']);
            }
            
            if (isset($filters['risk_type'])) {
                $query->whereHas('riskAssessment', function ($query) use ($filters) {
                    $query->where('risk_type', $filters['risk_type']);
                });
            }
        }
        
        return $query->orderBy('created_at', 'desc')->get();
    }
    
    /**
     * Find unacknowledged escalations.
     */
    public function findUnacknowledgedEscalations(): Collection
    {
        return RiskAlert::where('escalated', true)
            ->whereNull('acknowledged_at')
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    /**
     * Find alerts assigned to a specific user.
     */
    public function findByUser(User $user): Collection
    {
        return RiskAlert::where('acknowledged_by_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    /**
     * Find alerts for a specific client.
     */
    public function findByClientId(string $clientId): Collection
    {
        return RiskAlert::whereHas('riskAssessment', function ($query) use ($clientId) {
            $query->where('client_id', $clientId);
        })
        ->orderBy('created_at', 'desc')
        ->get();
    }
    
    /**
     * Create a new risk alert.
     */
    public function create(array $data): RiskAlert
    {
        return RiskAlert::create($data);
    }
    
    /**
     * Update a risk alert.
     */
    public function update(RiskAlert $alert, array $data): bool
    {
        return $alert->update($data);
    }
    
    /**
     * Acknowledge an alert.
     */
    public function acknowledge(RiskAlert $alert, User $user, ?string $notes = null): bool
    {
        $alert->acknowledge($user, $notes);
        return true;
    }
    
    /**
     * Resolve an alert.
     */
    public function resolve(RiskAlert $alert, string $resolutionNotes): bool
    {
        $alert->resolve($resolutionNotes);
        return true;
    }
    
    /**
     * Escalate an alert.
     */
    public function escalate(RiskAlert $alert): bool
    {
        $alert->escalate();
        return true;
    }
}
