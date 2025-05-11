<?php

namespace App\Domain\Enums;

enum EmotionType: string
{
    case PhysicalMisery = 'physical_misery';
    case Anger = 'anger';
    case Shame = 'shame';
    case Guilt = 'guilt';
    case Sadness = 'sadness';
    case Fear = 'fear';
    case Envy = 'envy';
    case Jealousy = 'jealousy';
    case Joy = 'joy';
    case Peace = 'peace';
    case Love = 'love';
}
