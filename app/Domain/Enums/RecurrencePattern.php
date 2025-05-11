<?php

namespace App\Domain\Enums;

enum RecurrencePattern: string
{
    case Daily = 'daily';
    case Weekly = 'weekly';
    case Monthly = 'monthly';
    case Custom = 'custom';
    case OneTime = 'one-time';
}
