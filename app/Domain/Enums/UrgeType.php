<?php

namespace App\Domain\Enums;

enum UrgeType: string
{
    case SelfHarm = 'self_harm';
    case Suicide = 'suicide';
    case Use = 'use';
}
