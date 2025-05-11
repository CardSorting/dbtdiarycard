<?php

namespace App\Domain\Enums;

enum RiskLevel: string
{
    case Low = 'low';
    case Moderate = 'moderate';
    case High = 'high';
    case Critical = 'critical';

    /**
     * Get the severity value of the risk level (for comparison).
     */
    public function severity(): int
    {
        return match($this) {
            self::Low => 1,
            self::Moderate => 2,
            self::High => 3,
            self::Critical => 4,
        };
    }

    /**
     * Determine if this risk level requires immediate attention.
     */
    public function requiresImmediateAttention(): bool
    {
        return $this === self::High || $this === self::Critical;
    }

    /**
     * Get a human-readable label for this risk level.
     */
    public function label(): string
    {
        return match($this) {
            self::Low => 'Low Risk',
            self::Moderate => 'Moderate Risk',
            self::High => 'High Risk',
            self::Critical => 'Critical Risk',
        };
    }

    /**
     * Get the CSS color class for this risk level.
     */
    public function colorClass(): string
    {
        return match($this) {
            self::Low => 'text-success',
            self::Moderate => 'text-warning',
            self::High => 'text-danger',
            self::Critical => 'text-danger font-weight-bold',
        };
    }
}
