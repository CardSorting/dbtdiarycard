<?php

namespace App\Domain\Enums;

enum ClientType: string
{
    case Residential = 'residential';
    case Outpatient = 'outpatient';
    case Other = 'other';
}
