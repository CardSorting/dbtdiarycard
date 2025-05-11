<?php

namespace App\Domain\Enums;

enum ActionType: string
{
    case SelfHarm = 'self_harm';
    case SuicideAttempt = 'suicide_attempt';
    case Lying = 'lying';
    case Avoid = 'avoid';
}
