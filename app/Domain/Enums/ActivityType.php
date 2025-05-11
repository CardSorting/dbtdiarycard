<?php

namespace App\Domain\Enums;

enum ActivityType: string
{
    case ClassSession = 'class_session';
    case Isolation = 'isolation';
    case Therapy = 'therapy';
    case GroupTherapy = 'group_therapy';
    case Recreation = 'recreation';
    case Meal = 'meal';
    case Medical = 'medical';
    case Other = 'other';
    
    /**
     * Get all activity types.
     *
     * @return array
     */
    public static function getAll(): array
    {
        return [
            self::ClassSession,
            self::Isolation,
            self::Therapy,
            self::GroupTherapy,
            self::Recreation,
            self::Meal,
            self::Medical,
            self::Other,
        ];
    }
    
    /**
     * Get display name for the activity type.
     *
     * @return string
     */
    public function getDisplayName(): string
    {
        return match ($this) {
            self::ClassSession => 'Class Session',
            self::Isolation => 'Isolation',
            self::Therapy => 'Therapy',
            self::GroupTherapy => 'Group Therapy',
            self::Recreation => 'Recreation',
            self::Meal => 'Meal',
            self::Medical => 'Medical',
            self::Other => 'Other',
        };
    }
}
