<?php

namespace App\Application\Commands\ClassSchedule;

use App\Application\Commands\CommandInterface;
use App\Domain\Enums\GenderRestriction;
use App\Domain\Enums\RecurrencePattern;

class CreateClassScheduleCommand implements CommandInterface
{
    public string $name;
    public ?string $description;
    public ?string $location;
    public string $startTime;
    public string $endTime;
    public string $genderRestriction;
    public string $recurrencePattern;
    public array $recurrenceConfig;
    public bool $isActive;
    public ?\DateTime $generateInstancesUntil;
    
    /**
     * Create a new CreateClassScheduleCommand instance.
     * 
     * @param string $name The name of the class
     * @param string|null $description The description of the class
     * @param string|null $location The location where the class takes place
     * @param string $startTime The class start time (format: H:i)
     * @param string $endTime The class end time (format: H:i)
     * @param string $genderRestriction Gender restriction (male, female, all)
     * @param string $recurrencePattern Recurrence pattern (daily, weekly, monthly, custom, one-time)
     * @param array $recurrenceConfig Recurrence configuration details
     * @param bool $isActive Whether the class schedule is active
     * @param \DateTime|null $generateInstancesUntil Generate class instances until this date
     */
    public function __construct(
        string $name,
        ?string $description,
        ?string $location,
        string $startTime,
        string $endTime,
        string $genderRestriction,
        string $recurrencePattern,
        array $recurrenceConfig,
        bool $isActive = true,
        ?\DateTime $generateInstancesUntil = null
    ) {
        $this->name = $name;
        $this->description = $description;
        $this->location = $location;
        $this->startTime = $startTime;
        $this->endTime = $endTime;
        $this->genderRestriction = $genderRestriction;
        $this->recurrencePattern = $recurrencePattern;
        $this->recurrenceConfig = $recurrenceConfig;
        $this->isActive = $isActive;
        $this->generateInstancesUntil = $generateInstancesUntil;
        
        $this->validate();
    }
    
    /**
     * Validate the command data.
     */
    private function validate(): void
    {
        // Validate required fields
        if (empty($this->name)) {
            throw new \InvalidArgumentException('Class name is required');
        }
        
        if (empty($this->startTime) || empty($this->endTime)) {
            throw new \InvalidArgumentException('Start time and end time are required');
        }
        
        // Validate time format
        if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $this->startTime)) {
            throw new \InvalidArgumentException('Start time must be in format HH:MM');
        }
        
        if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $this->endTime)) {
            throw new \InvalidArgumentException('End time must be in format HH:MM');
        }
        
        // Validate that start time is before end time
        if (strtotime($this->startTime) >= strtotime($this->endTime)) {
            throw new \InvalidArgumentException('End time must be after start time');
        }
        
        // Validate gender restriction
        try {
            GenderRestriction::from($this->genderRestriction);
        } catch (\ValueError $e) {
            throw new \InvalidArgumentException('Invalid gender restriction. Must be one of: male, female, all');
        }
        
        // Validate recurrence pattern
        try {
            $pattern = RecurrencePattern::from($this->recurrencePattern);
        } catch (\ValueError $e) {
            throw new \InvalidArgumentException('Invalid recurrence pattern. Must be one of: daily, weekly, monthly, custom, one-time');
        }
        
        // Validate recurrence config based on pattern
        switch ($pattern) {
            case RecurrencePattern::Weekly:
                if (!isset($this->recurrenceConfig['days']) || !is_array($this->recurrenceConfig['days'])) {
                    throw new \InvalidArgumentException('Weekly recurrence pattern requires days configuration');
                }
                break;
                
            case RecurrencePattern::Monthly:
                if (!isset($this->recurrenceConfig['dayOfMonth']) 
                    && (!isset($this->recurrenceConfig['ordinal']) || !isset($this->recurrenceConfig['day']))) {
                    throw new \InvalidArgumentException('Monthly recurrence pattern requires either dayOfMonth or ordinal+day configuration');
                }
                break;
                
            case RecurrencePattern::Custom:
                if (!isset($this->recurrenceConfig['dates']) || !is_array($this->recurrenceConfig['dates'])) {
                    throw new \InvalidArgumentException('Custom recurrence pattern requires dates configuration');
                }
                break;
        }
    }
}
