<?php

namespace App\Domain\Entities;

use App\Domain\Enums\MilestoneType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientMilestone extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'progress_analysis_id',
        'milestone_type',
        'achieved_date',
        'description',
        'supporting_evidence',
        'verified_by_id',
        'is_significant',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'milestone_type' => MilestoneType::class,
        'achieved_date' => 'datetime',
        'is_significant' => 'boolean',
        'supporting_evidence' => 'array',
    ];

    /**
     * Get the client that achieved the milestone.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the progress analysis that identified this milestone.
     */
    public function progressAnalysis(): BelongsTo
    {
        return $this->belongsTo(ProgressAnalysis::class);
    }

    /**
     * Get the user who verified this milestone.
     */
    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by_id');
    }

    /**
     * Check if this milestone is related to emotional regulation.
     */
    public function isEmotionalRegulation(): bool
    {
        return in_array($this->milestone_type, [
            MilestoneType::EMOTION_STABILITY_ACHIEVED,
            MilestoneType::EMOTION_AWARENESS_IMPROVED,
            MilestoneType::DISTRESS_TOLERANCE_IMPROVED,
        ]);
    }

    /**
     * Check if this milestone is related to urge management.
     */
    public function isUrgeManagement(): bool
    {
        return in_array($this->milestone_type, [
            MilestoneType::SUICIDE_URGE_REDUCED,
            MilestoneType::SELF_HARM_URGE_REDUCED,
            MilestoneType::SUBSTANCE_USE_URGE_REDUCED,
        ]);
    }

    /**
     * Check if this milestone is related to behavioral changes.
     */
    public function isBehavioralChange(): bool
    {
        return in_array($this->milestone_type, [
            MilestoneType::SELF_HARM_FREE_PERIOD,
            MilestoneType::SUICIDE_ATTEMPT_FREE_PERIOD,
            MilestoneType::SUBSTANCE_FREE_PERIOD,
        ]);
    }

    /**
     * Check if this milestone is related to skills utilization.
     */
    public function isSkillsUtilization(): bool
    {
        return in_array($this->milestone_type, [
            MilestoneType::SKILLS_CONSISTENTLY_APPLIED,
            MilestoneType::ADVANCED_SKILLS_MASTERED,
            MilestoneType::SKILLS_GENERALIZED,
        ]);
    }

    /**
     * Check if this milestone is related to treatment progression.
     */
    public function isTreatmentProgression(): bool
    {
        return in_array($this->milestone_type, [
            MilestoneType::PHASE_ONE_COMPLETED,
            MilestoneType::PHASE_TWO_COMPLETED,
            MilestoneType::TREATMENT_COMPLETED,
        ]);
    }

    /**
     * Add supporting evidence for this milestone.
     */
    public function addSupportingEvidence(string $evidenceType, mixed $evidenceValue): void
    {
        $evidence = $this->supporting_evidence ?? [];
        $evidence[] = [
            'type' => $evidenceType,
            'value' => $evidenceValue,
            'added_at' => now()->toDateTimeString(),
        ];
        $this->supporting_evidence = $evidence;
    }
}
