<?php

namespace App\Domain\Enums;

enum BreakType: string
{
    case Meal = 'meal';           // Unpaid meal break (typically 30-60 minutes)
    case Rest = 'rest';           // Paid rest break (typically 10-15 minutes)
    case Personal = 'personal';   // Personal time break
    case Medical = 'medical';     // Medical-related break
    case Other = 'other';         // Other types of breaks
    
    /**
     * Get the default duration in minutes for this break type.
     * These are common defaults but can be overridden by organization policy.
     *
     * @return int Default duration in minutes
     */
    public function getDefaultDuration(): int
    {
        return match($this) {
            self::Meal => 30,     // Default 30 minute meal break
            self::Rest => 15,     // Default 15 minute rest break
            self::Personal => 15,
            self::Medical => 15,
            self::Other => 15,
        };
    }
    
    /**
     * Determine if this break type is typically paid.
     * These are defaults and may vary by jurisdiction and employer policy.
     *
     * @return bool
     */
    public function isPaid(): bool
    {
        return match($this) {
            self::Meal => false,      // Meal breaks typically unpaid
            self::Rest => true,       // Rest breaks typically paid
            self::Personal => false,
            self::Medical => true,    // Medical breaks often paid
            self::Other => false,
        };
    }
    
    /**
     * Get a display name for this break type.
     *
     * @return string
     */
    public function getDisplayName(): string
    {
        return match($this) {
            self::Meal => 'Meal Break',
            self::Rest => 'Rest Break',
            self::Personal => 'Personal Break',
            self::Medical => 'Medical Break',
            self::Other => 'Other Break',
        };
    }
    
    /**
     * Check if this break is required to be tracked by law.
     * Some break types are legally mandated and must be tracked.
     *
     * @return bool
     */
    public function isLegallyMandated(): bool
    {
        return match($this) {
            self::Meal => true,   // Meal breaks often legally required
            self::Rest => true,   // Rest breaks often legally required
            default => false,
        };
    }
}
