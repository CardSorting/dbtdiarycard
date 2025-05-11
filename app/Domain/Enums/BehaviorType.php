<?php

namespace App\Domain\Enums;

enum BehaviorType: string
{
    case ApparentlyUnimportant = 'apparently_unimportant';
    case QualityOfLifeInterfering = 'quality_of_life_interfering';
}
