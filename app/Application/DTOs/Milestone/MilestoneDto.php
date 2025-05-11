<?php

namespace App\Application\DTOs\Milestone;

use App\Domain\Entities\ClientMilestone;
use App\Domain\Enums\MilestoneType;
use Carbon\Carbon;

class MilestoneDto
{
    public string $id;
    public string $clientId;
    public string $clientName;
    public MilestoneType $milestoneType;
    public string $description;
    public Carbon $achievedDate;
    public bool $isSignificant;
    public ?string $progressAnalysisId;
    public ?string $verifiedById;
    public ?string $verifierName;
    public array $supportingEvidence;
    
    /**
     * Create a new DTO from a ClientMilestone entity.
     */
    public static function fromEntity(ClientMilestone $milestone): self
    {
        $dto = new self();
        
        $dto->id = $milestone->id;
        $dto->clientId = $milestone->client_id;
        $dto->clientName = $milestone->client->user->name ?? 'Unknown';
        $dto->milestoneType = $milestone->milestone_type;
        $dto->description = $milestone->description ?? '';
        $dto->achievedDate = $milestone->achieved_date;
        $dto->isSignificant = $milestone->is_significant;
        $dto->progressAnalysisId = $milestone->progress_analysis_id;
        $dto->verifiedById = $milestone->verified_by_id;
        $dto->verifierName = $milestone->verifiedBy->name ?? null;
        $dto->supportingEvidence = $milestone->supporting_evidence ?? [];
        
        return $dto;
    }
    
    /**
     * Create a collection of DTOs from a collection of ClientMilestone entities.
     */
    public static function fromCollection($milestones): array
    {
        return $milestones->map(function ($milestone) {
            return self::fromEntity($milestone);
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
            'milestoneType' => $this->milestoneType->value,
            'milestoneTypeLabel' => $this->getMilestoneTypeLabel(),
            'description' => $this->description,
            'achievedDate' => $this->achievedDate->format('Y-m-d'),
            'isSignificant' => $this->isSignificant,
            'progressAnalysisId' => $this->progressAnalysisId,
            'verifiedById' => $this->verifiedById,
            'verifierName' => $this->verifierName,
            'supportingEvidence' => $this->supportingEvidence,
            'category' => $this->getMilestoneCategory(),
        ];
    }
    
    /**
     * Get a human-readable label for the milestone type.
     */
    private function getMilestoneTypeLabel(): string
    {
        $labels = [
            MilestoneType::EMOTION_STABILITY_ACHIEVED->value => 'Emotional Stability Achieved',
            MilestoneType::EMOTION_AWARENESS_IMPROVED->value => 'Emotion Awareness Improved',
            MilestoneType::DISTRESS_TOLERANCE_IMPROVED->value => 'Distress Tolerance Improved',
            MilestoneType::SUICIDE_URGE_REDUCED->value => 'Suicide Urge Reduced',
            MilestoneType::SELF_HARM_URGE_REDUCED->value => 'Self-Harm Urge Reduced',
            MilestoneType::SUBSTANCE_USE_URGE_REDUCED->value => 'Substance Use Urge Reduced',
            MilestoneType::SELF_HARM_FREE_PERIOD->value => 'Self-Harm Free Period',
            MilestoneType::SUICIDE_ATTEMPT_FREE_PERIOD->value => 'Suicide Attempt Free Period',
            MilestoneType::SUBSTANCE_FREE_PERIOD->value => 'Substance Free Period',
            MilestoneType::SKILLS_CONSISTENTLY_APPLIED->value => 'Skills Consistently Applied',
            MilestoneType::ADVANCED_SKILLS_MASTERED->value => 'Advanced Skills Mastered',
            MilestoneType::SKILLS_GENERALIZED->value => 'Skills Generalized',
            MilestoneType::CONSISTENT_DIARY_CARD_COMPLETION->value => 'Consistent Diary Card Completion',
            MilestoneType::CONSISTENT_SESSION_ATTENDANCE->value => 'Consistent Session Attendance',
            MilestoneType::THERAPY_GOALS_ACHIEVED->value => 'Therapy Goals Achieved',
            MilestoneType::PHASE_ONE_COMPLETED->value => 'Phase One Completed',
            MilestoneType::PHASE_TWO_COMPLETED->value => 'Phase Two Completed',
            MilestoneType::TREATMENT_COMPLETED->value => 'Treatment Completed',
            MilestoneType::IMPROVED_RELATIONSHIPS->value => 'Improved Relationships',
            MilestoneType::INTERPERSONAL_EFFECTIVENESS->value => 'Interpersonal Effectiveness',
            MilestoneType::INDEPENDENT_FUNCTIONING->value => 'Independent Functioning',
        ];
        
        return $labels[$this->milestoneType->value] ?? 'Unknown Milestone';
    }
    
    /**
     * Get the category for this milestone.
     */
    private function getMilestoneCategory(): string
    {
        if ($this->milestoneType === MilestoneType::EMOTION_STABILITY_ACHIEVED ||
            $this->milestoneType === MilestoneType::EMOTION_AWARENESS_IMPROVED ||
            $this->milestoneType === MilestoneType::DISTRESS_TOLERANCE_IMPROVED) {
            return 'Emotional Regulation';
        }
        
        if ($this->milestoneType === MilestoneType::SUICIDE_URGE_REDUCED ||
            $this->milestoneType === MilestoneType::SELF_HARM_URGE_REDUCED ||
            $this->milestoneType === MilestoneType::SUBSTANCE_USE_URGE_REDUCED) {
            return 'Urge Management';
        }
        
        if ($this->milestoneType === MilestoneType::SELF_HARM_FREE_PERIOD ||
            $this->milestoneType === MilestoneType::SUICIDE_ATTEMPT_FREE_PERIOD ||
            $this->milestoneType === MilestoneType::SUBSTANCE_FREE_PERIOD) {
            return 'Behavioral Change';
        }
        
        if ($this->milestoneType === MilestoneType::SKILLS_CONSISTENTLY_APPLIED ||
            $this->milestoneType === MilestoneType::ADVANCED_SKILLS_MASTERED ||
            $this->milestoneType === MilestoneType::SKILLS_GENERALIZED) {
            return 'Skills Utilization';
        }
        
        if ($this->milestoneType === MilestoneType::CONSISTENT_DIARY_CARD_COMPLETION ||
            $this->milestoneType === MilestoneType::CONSISTENT_SESSION_ATTENDANCE ||
            $this->milestoneType === MilestoneType::THERAPY_GOALS_ACHIEVED) {
            return 'Program Engagement';
        }
        
        if ($this->milestoneType === MilestoneType::PHASE_ONE_COMPLETED ||
            $this->milestoneType === MilestoneType::PHASE_TWO_COMPLETED ||
            $this->milestoneType === MilestoneType::TREATMENT_COMPLETED) {
            return 'Treatment Progression';
        }
        
        if ($this->milestoneType === MilestoneType::IMPROVED_RELATIONSHIPS ||
            $this->milestoneType === MilestoneType::INTERPERSONAL_EFFECTIVENESS ||
            $this->milestoneType === MilestoneType::INDEPENDENT_FUNCTIONING) {
            return 'Social/Interpersonal';
        }
        
        return 'Other';
    }
}
