<?php

namespace App\Domain\ValueObjects;

use App\Domain\Enums\RecurrencePattern;
use DateTime;
use DateInterval;
use DatePeriod;
use InvalidArgumentException;

class RecurrenceConfig
{
    private RecurrencePattern $pattern;
    private array $config;
    
    /**
     * Create a new RecurrenceConfig instance.
     *
     * @param RecurrencePattern $pattern The recurrence pattern (daily, weekly, etc.)
     * @param array $config The configuration for the recurrence pattern:
     *                     - For Weekly: ['days' => [0, 1, 3]] (0 = Sunday, 1 = Monday, etc.)
     *                     - For Monthly: ['dayOfMonth' => 15] or ['ordinal' => 'first', 'day' => 'monday']
     *                     - For Custom: ['dates' => ['2024-06-01', '2024-06-15', '2024-07-01']]
     *                     - For OneTime: [] (empty array)
     *                     - For Daily: ['excludeWeekends' => true/false] (optional)
     */
    public function __construct(RecurrencePattern $pattern, array $config)
    {
        $this->validateConfig($pattern, $config);
        
        $this->pattern = $pattern;
        $this->config = $config;
    }
    
    /**
     * Get the recurrence pattern.
     */
    public function pattern(): RecurrencePattern
    {
        return $this->pattern;
    }
    
    /**
     * Get the configuration.
     */
    public function config(): array
    {
        return $this->config;
    }
    
    /**
     * Calculate the next occurrences of this recurrence pattern.
     *
     * @param DateTime $from The start date to calculate from
     * @param int $count The number of occurrences to generate
     * @return array An array of DateTime objects representing the occurrences
     */
    public function getNextOccurrences(DateTime $from, int $count): array
    {
        $occurrences = [];
        $current = clone $from;
        
        switch ($this->pattern) {
            case RecurrencePattern::Daily:
                $occurrences = $this->getDailyOccurrences($current, $count);
                break;
                
            case RecurrencePattern::Weekly:
                $occurrences = $this->getWeeklyOccurrences($current, $count);
                break;
                
            case RecurrencePattern::Monthly:
                $occurrences = $this->getMonthlyOccurrences($current, $count);
                break;
                
            case RecurrencePattern::Custom:
                $occurrences = $this->getCustomOccurrences($current, $count);
                break;
                
            case RecurrencePattern::OneTime:
                // For one-time events, just return the from date
                $occurrences[] = clone $current;
                break;
        }
        
        return array_slice($occurrences, 0, $count);
    }
    
    /**
     * Get daily occurrences.
     */
    private function getDailyOccurrences(DateTime $from, int $count): array
    {
        $occurrences = [];
        $current = clone $from;
        $excludeWeekends = $this->config['excludeWeekends'] ?? false;
        
        while (count($occurrences) < $count) {
            $dayOfWeek = (int) $current->format('w'); // 0 (Sunday) to 6 (Saturday)
            
            if (!$excludeWeekends || ($dayOfWeek !== 0 && $dayOfWeek !== 6)) {
                $occurrences[] = clone $current;
            }
            
            $current->add(new DateInterval('P1D'));
        }
        
        return $occurrences;
    }
    
    /**
     * Get weekly occurrences.
     */
    private function getWeeklyOccurrences(DateTime $from, int $count): array
    {
        $occurrences = [];
        $current = clone $from;
        $days = $this->config['days'] ?? [];
        
        if (empty($days)) {
            throw new InvalidArgumentException('Weekly recurrence requires days configuration');
        }
        
        // Ensure we start on the current week
        $current->modify('sunday this week');
        
        while (count($occurrences) < $count) {
            foreach ($days as $day) {
                $date = clone $current;
                $date->modify("+$day day");
                
                if ($date >= $from) {
                    $occurrences[] = $date;
                    
                    if (count($occurrences) >= $count) {
                        break;
                    }
                }
            }
            
            // Move to next week
            $current->modify('+1 week');
        }
        
        return $occurrences;
    }
    
    /**
     * Get monthly occurrences.
     */
    private function getMonthlyOccurrences(DateTime $from, int $count): array
    {
        $occurrences = [];
        $current = clone $from;
        
        if (isset($this->config['dayOfMonth'])) {
            // Day of month recurrence (e.g., 15th of each month)
            $dayOfMonth = $this->config['dayOfMonth'];
            
            // Set to the first occurrence on or after the from date
            $current->setDate(
                (int) $current->format('Y'),
                (int) $current->format('m'),
                $dayOfMonth
            );
            
            if ($current < $from) {
                $current->modify('+1 month');
                $current->setDate(
                    (int) $current->format('Y'),
                    (int) $current->format('m'),
                    $dayOfMonth
                );
            }
            
            while (count($occurrences) < $count) {
                $occurrences[] = clone $current;
                
                $current->modify('+1 month');
                // Handle edge cases like Feb 30 by setting to last day of month if needed
                $lastDayOfMonth = (int) $current->format('t');
                if ($dayOfMonth > $lastDayOfMonth) {
                    $current->setDate(
                        (int) $current->format('Y'),
                        (int) $current->format('m'),
                        $lastDayOfMonth
                    );
                } else {
                    $current->setDate(
                        (int) $current->format('Y'),
                        (int) $current->format('m'),
                        $dayOfMonth
                    );
                }
            }
        } elseif (isset($this->config['ordinal']) && isset($this->config['day'])) {
            // Ordinal day recurrence (e.g., first Monday of each month)
            $ordinal = $this->config['ordinal'];
            $day = $this->config['day'];
            
            while (count($occurrences) < $count) {
                $date = clone $current;
                $date->modify("first day of this month");
                $date->modify("$ordinal $day of this month");
                
                if ($date >= $from) {
                    $occurrences[] = $date;
                }
                
                $current->modify('+1 month');
            }
        } else {
            throw new InvalidArgumentException('Invalid monthly recurrence configuration');
        }
        
        return $occurrences;
    }
    
    /**
     * Get custom occurrences.
     */
    private function getCustomOccurrences(DateTime $from, int $count): array
    {
        if (!isset($this->config['dates']) || !is_array($this->config['dates'])) {
            throw new InvalidArgumentException('Custom recurrence requires dates configuration');
        }
        
        $occurrences = [];
        $dates = $this->config['dates'];
        
        foreach ($dates as $dateString) {
            $date = new DateTime($dateString);
            
            if ($date >= $from) {
                $occurrences[] = $date;
            }
        }
        
        sort($occurrences);
        
        return $occurrences;
    }
    
    /**
     * Validate the configuration for the given pattern.
     */
    private function validateConfig(RecurrencePattern $pattern, array $config): void
    {
        switch ($pattern) {
            case RecurrencePattern::Weekly:
                if (!isset($config['days']) || !is_array($config['days'])) {
                    throw new InvalidArgumentException('Weekly recurrence requires days configuration');
                }
                break;
                
            case RecurrencePattern::Monthly:
                if (!isset($config['dayOfMonth']) && (!isset($config['ordinal']) || !isset($config['day']))) {
                    throw new InvalidArgumentException('Monthly recurrence requires either dayOfMonth or ordinal+day configuration');
                }
                break;
                
            case RecurrencePattern::Custom:
                if (!isset($config['dates']) || !is_array($config['dates'])) {
                    throw new InvalidArgumentException('Custom recurrence requires dates configuration');
                }
                break;
        }
    }
}
