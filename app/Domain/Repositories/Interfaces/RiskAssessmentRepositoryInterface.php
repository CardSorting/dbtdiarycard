<?php

namespace App\Domain\Repositories\Interfaces;

use App\Domain\Entities\Client;
use App\Domain\Entities\RiskAssessment;
use App\Domain\Enums\RiskType;
use Illuminate\Database\Eloquent\Collection;

interface RiskAssessmentRepositoryInterface
{
    /**
     * Find a risk assessment by ID.
     */
    public function findById(string $id): ?RiskAssessment;
    
    /**
     * Find risk assessments by client.
     */
    public function findByClient(Client $client, ?array $filters = null): Collection;
    
    /**
     * Find active risk assessment by client and type.
     */
    public function findActiveByClientAndType(Client $client, RiskType $riskType): ?RiskAssessment;
    
    /**
     * Find the latest risk assessments for a client.
     */
    public function findLatestByClient(Client $client, int $limit = 10): Collection;

    /**
     * Find clients with high risk assessments.
     */
    public function findClientsWithHighRisk(): Collection;

    /**
     * Find all critical risk assessments.
     */
    public function findCriticalRiskAssessments(): Collection;
    
    /**
     * Create a new risk assessment.
     */
    public function create(array $data): RiskAssessment;
    
    /**
     * Update a risk assessment.
     */
    public function update(RiskAssessment $riskAssessment, array $data): bool;
}
