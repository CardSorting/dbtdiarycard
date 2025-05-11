<?php

namespace App\Application\DTOs\ProgressAnalysis;

use App\Domain\Entities\ProgressAnalysis;
use Carbon\Carbon;

class ProgressAnalysisDto
{
    public string $id;
    public string $clientId;
    public string $clientName;
    public array $metrics;
    public string $summary;
    public Carbon $analysisDate;
    public Carbon $periodStart;
    public Carbon $periodEnd;
    public int $riskLevel;
    public ?int $estimatedRemainingTreatmentDays;
    public array $recommendedActions;
    public array $milestones;
    
    /**
     * Create a new DTO from a ProgressAnalysis entity.
     */
    public static function fromEntity(ProgressAnalysis $analysis): self
    {
        $dto = new self();
        
        $dto->id = $analysis->id;
        $dto->clientId = $analysis->client_id;
        $dto->clientName = $analysis->client->user->name ?? 'Unknown';
        $dto->metrics = $analysis->metrics_data ?? [];
        $dto->summary = $analysis->summary ?? '';
        $dto->analysisDate = $analysis->analysis_date;
        $dto->periodStart = $analysis->analysis_period_start;
        $dto->periodEnd = $analysis->analysis_period_end;
        $dto->riskLevel = $analysis->risk_level;
        $dto->estimatedRemainingTreatmentDays = $analysis->estimated_remaining_treatment_days;
        $dto->recommendedActions = $analysis->recommended_actions ?? [];
        
        // Load associated milestones
        $dto->milestones = $analysis->milestones->map(function ($milestone) {
            return [
                'id' => $milestone->id,
                'milestoneType' => $milestone->milestone_type->value,
                'description' => $milestone->description,
                'achievedDate' => $milestone->achieved_date->format('Y-m-d'),
                'isSignificant' => $milestone->is_significant,
            ];
        })->toArray();
        
        return $dto;
    }
    
    /**
     * Create a collection of DTOs from a collection of ProgressAnalysis entities.
     */
    public static function fromCollection($analyses): array
    {
        return $analyses->map(function ($analysis) {
            return self::fromEntity($analysis);
        })->toArray();
    }
    
    /**
     * Convert DTO to array.
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'clientId' => $this->clientId,
            'clientName' => $this->clientName,
            'metrics' => $this->metrics,
            'summary' => $this->summary,
            'analysisDate' => $this->analysisDate->format('Y-m-d'),
            'periodStart' => $this->periodStart->format('Y-m-d'),
            'periodEnd' => $this->periodEnd->format('Y-m-d'),
            'riskLevel' => $this->riskLevel,
            'estimatedRemainingTreatmentDays' => $this->estimatedRemainingTreatmentDays,
            'recommendedActions' => $this->recommendedActions,
            'milestones' => $this->milestones,
        ];
    }
}
