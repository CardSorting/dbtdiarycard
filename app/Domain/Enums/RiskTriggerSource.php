<?php

namespace App\Domain\Enums;

enum RiskTriggerSource: string
{
    case EmotionRating = 'emotion_rating';
    case UrgeRating = 'urge_rating';
    case ActionRecord = 'action_record';
    case SubstanceUse = 'substance_use';
    case SleepPattern = 'sleep_pattern';
    case SkillUseFrequency = 'skill_use_frequency';
    case ManualAssessment = 'manual_assessment';
    case DiaryCardAnalysis = 'diary_card_analysis';

    /**
     * Get a human-readable label for this trigger source.
     */
    public function label(): string
    {
        return match($this) {
            self::EmotionRating => 'Emotion Rating',
            self::UrgeRating => 'Urge Rating',
            self::ActionRecord => 'Action Record',
            self::SubstanceUse => 'Substance Use',
            self::SleepPattern => 'Sleep Pattern',
            self::SkillUseFrequency => 'Skill Use Frequency',
            self::ManualAssessment => 'Manual Assessment',
            self::DiaryCardAnalysis => 'Diary Card Analysis',
        };
    }

    /**
     * Get a description of this trigger source.
     */
    public function description(): string
    {
        return match($this) {
            self::EmotionRating => 'Risk triggered by high emotion ratings (e.g., sadness, anger)',
            self::UrgeRating => 'Risk triggered by high urge ratings (e.g., self-harm, suicide)',
            self::ActionRecord => 'Risk triggered by recorded actions (e.g., self-harm, suicide attempt)',
            self::SubstanceUse => 'Risk triggered by substance use records',
            self::SleepPattern => 'Risk triggered by concerning sleep patterns',
            self::SkillUseFrequency => 'Risk triggered by low skill use frequency',
            self::ManualAssessment => 'Risk manually assessed by a clinician',
            self::DiaryCardAnalysis => 'Risk determined by overall diary card analysis',
        };
    }

    /**
     * Get the related risk type for this trigger source.
     */
    public function relatedRiskType(): ?RiskType
    {
        return match($this) {
            self::EmotionRating => RiskType::Emotional,
            self::UrgeRating => null, // Depends on the specific urge type
            self::ActionRecord => null, // Depends on the specific action type
            self::SubstanceUse => RiskType::Substance,
            self::SleepPattern => RiskType::Emotional,
            self::SkillUseFrequency => null, // Could affect multiple risk types
            self::ManualAssessment => null, // Depends on clinician assessment
            self::DiaryCardAnalysis => RiskType::Overall,
        };
    }
}
