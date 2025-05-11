<?php

namespace App\Domain\Enums;

enum MetricType: string
{
    // Emotional regulation metrics
    case EMOTION_INTENSITY = 'emotion_intensity';
    case EMOTION_VARIANCE = 'emotion_variance';
    case NEGATIVE_EMOTION_REDUCTION = 'negative_emotion_reduction';
    case POSITIVE_EMOTION_INCREASE = 'positive_emotion_increase';
    
    // Urge management metrics
    case URGE_INTENSITY = 'urge_intensity';
    case URGE_FREQUENCY = 'urge_frequency';
    case DAYS_BETWEEN_HIGH_URGES = 'days_between_high_urges';
    
    // Behavioral metrics
    case RISK_BEHAVIOR_OCCURRENCE = 'risk_behavior_occurrence';
    case DAYS_BETWEEN_RISK_BEHAVIORS = 'days_between_risk_behaviors';
    case SUBSTANCE_USE_FREQUENCY = 'substance_use_frequency';
    
    // Skills utilization metrics
    case SKILL_USAGE_FREQUENCY = 'skill_usage_frequency';
    case SKILL_EFFECTIVENESS = 'skill_effectiveness';
    case SKILL_PROGRESSION = 'skill_progression';
    
    // Program engagement metrics
    case DIARY_CARD_COMPLETION = 'diary_card_completion';
    case SESSION_ATTENDANCE = 'session_attendance';
    case THERAPY_COMPLIANCE = 'therapy_compliance';
    
    // Treatment duration and progress
    case TIME_TO_MILESTONE = 'time_to_milestone';
    case PREDICTED_TREATMENT_DURATION = 'predicted_treatment_duration';
    case RELAPSE_RISK = 'relapse_risk';
    
    // Well-being indicators
    case SLEEP_QUALITY = 'sleep_quality';
    case PHYSICAL_WELLBEING = 'physical_wellbeing';
}
