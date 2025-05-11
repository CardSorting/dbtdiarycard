<?php

namespace App\Domain\Enums;

enum ActivityType: string
{
    case ClassSession = 'class';
    case Isolation = 'isolation';
    case Therapy = 'therapy';
    case GroupTherapy = 'group_therapy';
    case Recreation = 'recreation';
    case Meal = 'meal';
    case Medical = 'medical';
    case Other = 'other';
}
