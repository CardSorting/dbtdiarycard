<?php

namespace App\Application\DTOs\Risk;

use App\Domain\Entities\RiskAssessment;
use App\Domain\Enums\RiskLevel;
use App\Domain\Enums\RiskType;

class RiskAssessmentDto
{
    /**
     * @var string
     */
    public string $id;

    /**
     * @var string
     */
    public string $clientId;

    /**
     * @var string
     */
    public string $clientName;

    /**
     * @var string
     */
    public string $riskType;

    /**
     * @var string
     */
    public string $riskTypeLabel;

    /**
     * @var string
     */
    public string $riskLevel;

    /**
     * @var string
     */
    public string $riskLevelLabel;

    /**
     * @var string
     */
    public string $riskLevelColorClass;

    /**
     * @var string
     */
    public string $generatedAt;

    /**
     * @var string|null
     */
    public ?string $notes;

    /**
     * @var bool
     */
    public bool $isActive;

    /**
     * @var string|null
     */
    public ?string $reviewedById;

    /**
     * @var string|null
     */
    public ?string $reviewedByName;

    /**
     * @var string|null
     */
    public ?string $reviewedAt;

    /**
     * @var array
     */
    public array $riskFactors;

    /**
     * @var array
     */
    public array $alerts;

    /**
     * @var string|null
     */
    public ?string $diaryCardId;

    /**
     * @var bool
     */
    public bool $requiresImmediateAttention;

    /**
     * @var bool
     */
    public bool $isEscalated;

    /**
     * Convert a RiskAssessment entity to a DTO.
     *
     * @param RiskAssessment $assessment
     * @param bool $includeFactors Include risk factors in the DTO
     * @param bool $includeAlerts Include alerts in the DTO
     * @return self
     */
    public static function fromEntity(
        RiskAssessment $assessment,
        bool $includeFactors = false,
        bool $includeAlerts = false
    ): self {
        $dto = new self();
        
        $dto->id = $assessment->id;
        $dto->clientId = $assessment->client_id;
        $dto->clientName = $assessment->client->name ?? 'Unknown Client';
        $dto->riskType = $assessment->risk_type->value;
        $dto->riskTypeLabel = $assessment->risk_type->label();
        $dto->riskLevel = $assessment->risk_level->value;
        $dto->riskLevelLabel = $assessment->risk_level->label();
        $dto->riskLevelColorClass = $assessment->risk_level->colorClass();
        $dto->generatedAt = $assessment->generated_at->format('Y-m-d H:i:s');
        $dto->notes = $assessment->notes;
        $dto->isActive = $assessment->is_active;
        $dto->reviewedById = $assessment->reviewed_by_id;
        $dto->reviewedByName = $assessment->reviewedBy->name ?? null;
        $dto->reviewedAt = $assessment->reviewed_at ? $assessment->reviewed_at->format('Y-m-d H:i:s') : null;
        $dto->diaryCardId = $assessment->diary_card_id;
        $dto->requiresImmediateAttention = $assessment->requiresImmediateAction();
        $dto->isEscalated = $assessment->isEscalated();
        
        // Include risk factors if requested
        $dto->riskFactors = [];
        if ($includeFactors) {
            foreach ($assessment->riskFactors as $factor) {
                $dto->riskFactors[] = [
                    'id' => $factor->id,
                    'factorType' => $factor->factor_type->value,
                    'factorTypeLabel' => $factor->factor_type->label(),
                    'factorValue' => $factor->factor_value,
                    'factorDetails' => $factor->factor_details,
                    'description' => $factor->getDescription(),
                    'isSignificant' => $factor->isSignificant(),
                ];
            }
        }
        
        // Include alerts if requested
        $dto->alerts = [];
        if ($includeAlerts) {
            foreach ($assessment->riskAlerts as $alert) {
                $dto->alerts[] = [
                    'id' => $alert->id,
                    'triggerSource' => $alert->trigger_source->value,
                    'triggerSourceLabel' => $alert->trigger_source->label(),
                    'acknowledged' => !$alert->isPending(),
                    'acknowledgedAt' => $alert->acknowledged_at ? $alert->acknowledged_at->format('Y-m-d H:i:s') : null,
                    'escalated' => $alert->escalated,
                    'resolved' => $alert->isResolved(),
                    'resolvedAt' => $alert->resolved_at ? $alert->resolved_at->format('Y-m-d H:i:s') : null,
                ];
            }
        }
        
        return $dto;
    }

    /**
     * Convert multiple RiskAssessment entities to DTOs.
     *
     * @param \Illuminate\Database\Eloquent\Collection $assessments
     * @param bool $includeFactors Include risk factors in the DTOs
     * @param bool $includeAlerts Include alerts in the DTOs
     * @return array
     */
    public static function fromEntities(
        $assessments,
        bool $includeFactors = false,
        bool $includeAlerts = false
    ): array {
        $dtos = [];
        
        foreach ($assessments as $assessment) {
            $dtos[] = self::fromEntity($assessment, $includeFactors, $includeAlerts);
        }
        
        return $dtos;
    }
}
