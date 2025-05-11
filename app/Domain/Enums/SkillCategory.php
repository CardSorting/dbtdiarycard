<?php

namespace App\Domain\Enums;

enum SkillCategory: string
{
    case CoreMindfulness = 'core_mindfulness';
    case InterpersonalEffectiveness = 'interpersonal_effectiveness';
    case EmotionRegulation = 'emotion_regulation';
    case DistressTolerance = 'distress_tolerance';
    case MiddlePath = 'middle_path';
    case Addictions = 'addictions';
}
