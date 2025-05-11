<?php

namespace App\Domain\Enums;

enum RiskType: string
{
    case SelfHarm = 'self_harm';
    case Suicide = 'suicide';
    case Substance = 'substance';
    case Emotional = 'emotional';
    case Overall = 'overall';

    /**
     * Get a human-readable label for this risk type.
     */
    public function label(): string
    {
        return match($this) {
            self::SelfHarm => 'Self-Harm Risk',
            self::Suicide => 'Suicide Risk',
            self::Substance => 'Substance Use Risk',
            self::Emotional => 'Emotional Distress Risk',
            self::Overall => 'Overall Risk',
        };
    }

    /**
     * Get the description of what this risk type evaluates.
     */
    public function description(): string
    {
        return match($this) {
            self::SelfHarm => 'Evaluates the risk of client engaging in self-harm behaviors',
            self::Suicide => 'Evaluates the risk of suicidal thoughts or behaviors',
            self::Substance => 'Evaluates the risk of substance use or relapse',
            self::Emotional => 'Evaluates the risk of emotional crisis or distress',
            self::Overall => 'Composite evaluation of all risk factors',
        };
    }

    /**
     * Get the priority order of this risk type (higher number = higher priority).
     */
    public function priority(): int
    {
        return match($this) {
            self::Suicide => 5,
            self::SelfHarm => 4,
            self::Substance => 3,
            self::Emotional => 2,
            self::Overall => 1,
        };
    }

    /**
     * Get all risk types except Overall.
     */
    public static function getSpecificRiskTypes(): array
    {
        return [
            self::SelfHarm,
            self::Suicide,
            self::Substance,
            self::Emotional,
        ];
    }
}
