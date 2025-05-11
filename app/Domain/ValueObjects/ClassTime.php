<?php

namespace App\Domain\ValueObjects;

use DateTime;
use InvalidArgumentException;
use DateInterval;

class ClassTime
{
    private DateTime $startTime;
    private DateTime $endTime;
    
    public function __construct(DateTime $startTime, DateTime $endTime)
    {
        if ($startTime >= $endTime) {
            throw new InvalidArgumentException('End time must be after start time');
        }
        
        $this->startTime = $startTime;
        $this->endTime = $endTime;
    }
    
    public function startTime(): DateTime
    {
        return $this->startTime;
    }
    
    public function endTime(): DateTime
    {
        return $this->endTime;
    }
    
    public function durationInMinutes(): int
    {
        return $this->startTime->diff($this->endTime)->h * 60 + $this->startTime->diff($this->endTime)->i;
    }
    
    public function overlaps(ClassTime $other): bool
    {
        // Check if this class time overlaps with another class time
        return ($this->startTime < $other->endTime()) && ($this->endTime > $other->startTime());
    }
    
    public function formatStartTime(string $format = 'g:i A'): string
    {
        return $this->startTime->format($format);
    }
    
    public function formatEndTime(string $format = 'g:i A'): string
    {
        return $this->endTime->format($format);
    }
    
    public function formatTimeRange(string $format = 'g:i A'): string
    {
        return $this->formatStartTime($format) . ' - ' . $this->formatEndTime($format);
    }
}
