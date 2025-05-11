<?php

namespace App\Domain\Enums;

enum SubstanceType: string
{
    case StreetDrugs = 'street_drugs';
    case Alcohol = 'alcohol';
    case Prescriptions = 'prescriptions';
    case OverTheCounter = 'over_the_counter';
}
