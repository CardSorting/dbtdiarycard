<?php

namespace App\Domain\Enums;

enum MilestoneType: string
{
    // Emotional regulation milestones
    case EMOTION_STABILITY_ACHIEVED = 'emotion_stability_achieved';
    case EMOTION_AWARENESS_IMPROVED = 'emotion_awareness_improved';
    case DISTRESS_TOLERANCE_IMPROVED = 'distress_tolerance_improved';
    
    // Urge management milestones
    case SUICIDE_URGE_REDUCED = 'suicide_urge_reduced';
    case SELF_HARM_URGE_REDUCED = 'self_harm_urge_reduced';
    case SUBSTANCE_USE_URGE_REDUCED = 'substance_use_urge_reduced';
    
    // Behavioral milestones
    case SELF_HARM_FREE_PERIOD = 'self_harm_free_period';
    case SUICIDE_ATTEMPT_FREE_PERIOD = 'suicide_attempt_free_period';
    case SUBSTANCE_FREE_PERIOD = 'substance_free_period';
    
    // Skills utilization milestones
    case SKILLS_CONSISTENTLY_APPLIED = 'skills_consistently_applied';
    case ADVANCED_SKILLS_MASTERED = 'advanced_skills_mastered';
    case SKILLS_GENERALIZED = 'skills_generalized';
    
    // Program engagement milestones
    case CONSISTENT_DIARY_CARD_COMPLETION = 'consistent_diary_card_completion';
    case CONSISTENT_SESSION_ATTENDANCE = 'consistent_session_attendance';
    case THERAPY_GOALS_ACHIEVED = 'therapy_goals_achieved';
    
    // Treatment progression milestones
    case PHASE_ONE_COMPLETED = 'phase_one_completed';
    case PHASE_TWO_COMPLETED = 'phase_two_completed';
    case TREATMENT_COMPLETED = 'treatment_completed';
    
    // Social/interpersonal milestones
    case IMPROVED_RELATIONSHIPS = 'improved_relationships';
    case INTERPERSONAL_EFFECTIVENESS = 'interpersonal_effectiveness';
    case INDEPENDENT_FUNCTIONING = 'independent_functioning';
}
