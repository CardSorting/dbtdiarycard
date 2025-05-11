<?php

namespace App\Domain\Enums;

enum ClientStageType: string
{
    case Admitted = 'admitted';
    case Residential = 'residential';
    case Graduation = 'graduation';
}
