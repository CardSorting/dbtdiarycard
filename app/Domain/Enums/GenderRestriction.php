<?php

namespace App\Domain\Enums;

enum GenderRestriction: string
{
    case Male = 'male';
    case Female = 'female';
    case All = 'all';
}
