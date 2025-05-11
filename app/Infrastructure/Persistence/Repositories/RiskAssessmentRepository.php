<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Entities\Client;
use App\Domain\Entities\RiskAssessment;
use App\Domain\Enums\RiskLevel;
use App\Domain\Enums\RiskType;
use App\Domain\Repositories\Interfaces\RiskAssessmentRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class RiskAssessmentRepository implements RiskAssessmentRepositoryInterface
{
    /**
     * Find a risk assessment by ID.
     */
    public function findById(string $id): ?RiskAssessment
    {
        return RiskAssessment::find($id);
    }
    
    /**
     * Find risk assessments by client.
     */
    public function findByClient(Client $client, ?array $filters = null): Collection
    {
        $query = RiskAssessment::where('client_id', $client->id);
        
        if ($filters) {
            if (isset($filters['risk_type'])) {
                $query->where('risk_type', $filters['risk_type']);
            }
            
            if (isset($filters['is_active'])) {
                $query->where('is_active', $filters['is_active']);
            }
            
            if (isset($filters['start_date'])) {
                $query->where('generated_at', '>=', $filters['start_date']);
            }
            
            if (isset($filters['end_date'])) {
                $query->where('generated_at', '<=', $filters['end_date']);
            }
        }
        
        return $query->orderBy('generated_at', 'desc')->get();
    }
    
    /**
     * Find active risk assessment by client and type.
     */
    public function findActiveByClientAndType(Client $client, RiskType $riskType): ?RiskAssessment
    {
        return RiskAssessment::where('client_id', $client->id)
            ->where('risk_type', $riskType->value)
            ->where('is_active', true)
            ->orderBy('generated_at', 'desc')
            ->first();
    }
    
    /**
     * Find the latest risk assessments for a client.
     */
    public function findLatestByClient(Client $client, int $limit = 10): Collection
    {
        return RiskAssessment::where('client_id', $client->id)
            ->orderBy('generated_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Find clients with high risk assessments.
     */
    public function findClientsWithHighRisk(): Collection
    {
        // Find distinct clients who have high or critical risk assessments
        $clientIds = RiskAssessment::where('is_active', true)
            ->whereIn('risk_level', [RiskLevel::High->value, RiskLevel::Critical->value])
            ->select('client_id')
            ->distinct()
            ->pluck('client_id');
            
        return Client::whereIn('id', $clientIds)->get();
    }

    /**
     * Find all critical risk assessments.
     */
    public function findCriticalRiskAssessments(): Collection
    {
        return RiskAssessment::where('is_active', true)
            ->where('risk_level', RiskLevel::Critical->value)
            ->orderBy('generated_at', 'desc')
            ->get();
    }
    
    /**
     * Create a new risk assessment.
     */
    public function create(array $data): RiskAssessment
    {
        return RiskAssessment::create($data);
    }
    
    /**
     * Update a risk assessment.
     */
    public function update(RiskAssessment $riskAssessment, array $data): bool
    {
        return $riskAssessment->update($data);
    }
}
