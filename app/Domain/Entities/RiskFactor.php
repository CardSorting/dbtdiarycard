<?php

namespace App\Domain\Entities;

use App\Domain\Enums\RiskTriggerSource;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskFactor extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'risk_assessment_id',
        'factor_type',
        'factor_value',
        'factor_details',
        'contribution_weight',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'factor_type' => RiskTriggerSource::class,
        'factor_value' => 'float',
        'factor_details' => 'array',
        'contribution_weight' => 'float',
    ];

    /**
     * Get the risk assessment that owns this factor.
     */
    public function riskAssessment(): BelongsTo
    {
        return $this->belongsTo(RiskAssessment::class);
    }

    /**
     * Get a description of this risk factor.
     */
    public function getDescription(): string
    {
        $details = $this->factor_details;
        $value = $this->getNormalizedValue();
        $descriptor = $this->getValueDescriptor($value);
        
        $description = "{$descriptor} {$this->factor_type->label()}";
        
        if (isset($details['context'])) {
            $description .= ": {$details['context']}";
        }
        
        return $description;
    }

    /**
     * Get the normalized value of this factor (0-1 scale).
     */
    public function getNormalizedValue(): float
    {
        // Ensure the value is between 0 and 1
        return max(0, min(1, $this->factor_value));
    }

    /**
     * Get a descriptor for the factor value.
     */
    private function getValueDescriptor(float $value): string
    {
        if ($value >= 0.8) {
            return 'Very High';
        } elseif ($value >= 0.6) {
            return 'High';
        } elseif ($value >= 0.4) {
            return 'Moderate';
        } elseif ($value >= 0.2) {
            return 'Low';
        } else {
            return 'Very Low';
        }
    }

    /**
     * Get the weighted value of this risk factor.
     */
    public function getWeightedValue(): float
    {
        return $this->factor_value * $this->contribution_weight;
    }

    /**
     * Check if this factor is significant (above a threshold).
     */
    public function isSignificant(float $threshold = 0.6): bool
    {
        return $this->factor_value >= $threshold;
    }

    /**
     * Create a factor from an emotion rating.
     */
    public static function fromEmotionRating(RiskAssessment $assessment, EmotionRating $rating): self
    {
        // Normalize the rating from 0-5 scale to 0-1 scale
        $normalizedValue = $rating->rating / 5;
        
        return $assessment->riskFactors()->create([
            'factor_type' => RiskTriggerSource::EmotionRating,
            'factor_value' => $normalizedValue,
            'factor_details' => [
                'emotion_type' => $rating->emotion_type->value,
                'rating' => $rating->rating,
                'notes' => $rating->notes,
                'context' => "Rated {$rating->emotion_type->value} as {$rating->rating}/5",
            ],
            'contribution_weight' => self::getEmotionContributionWeight($rating->emotion_type),
        ]);
    }

    /**
     * Create a factor from an urge rating.
     */
    public static function fromUrgeRating(RiskAssessment $assessment, UrgeRating $rating): self
    {
        // Normalize the rating from 0-5 scale to 0-1 scale
        $normalizedValue = $rating->rating / 5;
        
        return $assessment->riskFactors()->create([
            'factor_type' => RiskTriggerSource::UrgeRating,
            'factor_value' => $normalizedValue,
            'factor_details' => [
                'urge_type' => $rating->urge_type->value,
                'rating' => $rating->rating,
                'notes' => $rating->notes,
                'context' => "Rated {$rating->urge_type->value} urge as {$rating->rating}/5",
            ],
            'contribution_weight' => self::getUrgeContributionWeight($rating->urge_type),
        ]);
    }

    /**
     * Create a factor from an action record.
     */
    public static function fromActionRecord(RiskAssessment $assessment, ActionRecord $action): self
    {
        // Action either occurred (1.0) or didn't (0.0)
        $value = $action->occurred ? 1.0 : 0.0;
        
        return $assessment->riskFactors()->create([
            'factor_type' => RiskTriggerSource::ActionRecord,
            'factor_value' => $value,
            'factor_details' => [
                'action_type' => $action->action_type->value,
                'occurred' => $action->occurred,
                'count' => $action->count,
                'notes' => $action->notes,
                'context' => $action->occurred 
                    ? "Reported {$action->action_type->value}" . ($action->count > 1 ? " ({$action->count} times)" : "")
                    : "No {$action->action_type->value} reported",
            ],
            'contribution_weight' => self::getActionContributionWeight($action->action_type),
        ]);
    }

    /**
     * Get the contribution weight for an emotion type.
     */
    private static function getEmotionContributionWeight($emotionType): float
    {
        // Negative emotions contribute more to risk than positive ones
        return match($emotionType->value) {
            'physical_misery' => 0.7,
            'anger' => 0.8,
            'shame' => 0.7,
            'guilt' => 0.7,
            'sadness' => 0.8,
            'fear' => 0.7,
            'envy' => 0.5,
            'jealousy' => 0.5,
            'joy' => 0.3, // Low weight since it's a positive emotion
            'peace' => 0.3, // Low weight since it's a positive emotion
            'love' => 0.3, // Low weight since it's a positive emotion
            default => 0.5,
        };
    }

    /**
     * Get the contribution weight for an urge type.
     */
    private static function getUrgeContributionWeight($urgeType): float
    {
        return match($urgeType->value) {
            'self_harm' => 0.9,
            'suicide' => 1.0,
            'use' => 0.8,
            default => 0.7,
        };
    }

    /**
     * Get the contribution weight for an action type.
     */
    private static function getActionContributionWeight($actionType): float
    {
        return match($actionType->value) {
            'self_harm' => 0.9,
            'suicide_attempt' => 1.0,
            'substance_use' => 0.8,
            default => 0.7,
        };
    }
}
