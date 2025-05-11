<?php

namespace App\Application\DTOs\ClassSchedule;

use App\Domain\Entities\ClassSchedule;
use App\Domain\Enums\GenderRestriction;
use App\Domain\Enums\RecurrencePattern;
use DateTime;

class ClassScheduleDto
{
    public string $id;
    public string $name;
    public ?string $description;
    public ?string $location;
    public string $startTime;
    public string $endTime;
    public string $genderRestriction;
    public string $recurrencePattern;
    public array $recurrenceConfig;
    public bool $isActive;
    public string $createdAt;
    public string $updatedAt;
    public string $formattedTimeRange;
    public int $durationInMinutes;

    /**
     * Create a new DTO from a ClassSchedule entity.
     *
     * @param ClassSchedule $classSchedule
     * @return self
     */
    public static function fromEntity(ClassSchedule $classSchedule): self
    {
        $dto = new self();
        $dto->id = $classSchedule->id;
        $dto->name = $classSchedule->name;
        $dto->description = $classSchedule->description;
        $dto->location = $classSchedule->location;
        $dto->startTime = $classSchedule->start_time->format('H:i');
        $dto->endTime = $classSchedule->end_time->format('H:i');
        $dto->genderRestriction = $classSchedule->gender_restriction->value;
        $dto->recurrencePattern = $classSchedule->recurrence_pattern;
        $dto->recurrenceConfig = $classSchedule->recurrence_config;
        $dto->isActive = $classSchedule->is_active;
        $dto->createdAt = $classSchedule->created_at->format('Y-m-d H:i:s');
        $dto->updatedAt = $classSchedule->updated_at->format('Y-m-d H:i:s');
        $dto->formattedTimeRange = $classSchedule->getFormattedTimeRange();
        $dto->durationInMinutes = $classSchedule->getDurationInMinutes();

        return $dto;
    }

    /**
     * Convert an array of ClassSchedule entities to an array of DTOs.
     *
     * @param array|\Illuminate\Support\Collection $classSchedules
     * @return array
     */
    public static function fromEntities($classSchedules): array
    {
        $dtos = [];
        
        foreach ($classSchedules as $classSchedule) {
            $dtos[] = self::fromEntity($classSchedule);
        }
        
        return $dtos;
    }

    /**
     * Get the recurrence pattern display name.
     *
     * @return string
     */
    public function getRecurrencePatternDisplay(): string
    {
        $pattern = RecurrencePattern::from($this->recurrencePattern);
        
        return match ($pattern) {
            RecurrencePattern::Daily => 'Daily',
            RecurrencePattern::Weekly => 'Weekly',
            RecurrencePattern::Monthly => 'Monthly',
            RecurrencePattern::Custom => 'Custom',
            RecurrencePattern::OneTime => 'One-time',
        };
    }

    /**
     * Get gender restriction display.
     *
     * @return string
     */
    public function getGenderRestrictionDisplay(): string
    {
        $restriction = GenderRestriction::from($this->genderRestriction);
        
        return match ($restriction) {
            GenderRestriction::Male => 'Male only',
            GenderRestriction::Female => 'Female only',
            GenderRestriction::All => 'All genders',
        };
    }

    /**
     * Get human-readable recurrence description.
     *
     * @return string
     */
    public function getRecurrenceDescription(): string
    {
        $pattern = RecurrencePattern::from($this->recurrencePattern);
        
        return match ($pattern) {
            RecurrencePattern::Daily => $this->getDailyRecurrenceDescription(),
            RecurrencePattern::Weekly => $this->getWeeklyRecurrenceDescription(),
            RecurrencePattern::Monthly => $this->getMonthlyRecurrenceDescription(),
            RecurrencePattern::Custom => 'Custom schedule',
            RecurrencePattern::OneTime => 'One-time event',
        };
    }

    /**
     * Get description for daily recurrence.
     */
    private function getDailyRecurrenceDescription(): string
    {
        $excludeWeekends = $this->recurrenceConfig['excludeWeekends'] ?? false;
        
        return $excludeWeekends ? 'Daily (weekdays only)' : 'Daily';
    }

    /**
     * Get description for weekly recurrence.
     */
    private function getWeeklyRecurrenceDescription(): string
    {
        if (!isset($this->recurrenceConfig['days']) || empty($this->recurrenceConfig['days'])) {
            return 'Weekly';
        }
        
        $days = $this->recurrenceConfig['days'];
        $dayNames = [
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
        ];
        
        $daysList = array_map(function ($day) use ($dayNames) {
            return $dayNames[$day] ?? '';
        }, $days);
        
        return 'Weekly on ' . implode(', ', $daysList);
    }

    /**
     * Get description for monthly recurrence.
     */
    private function getMonthlyRecurrenceDescription(): string
    {
        if (isset($this->recurrenceConfig['dayOfMonth'])) {
            $day = $this->recurrenceConfig['dayOfMonth'];
            return "Monthly on day {$day}";
        }
        
        if (isset($this->recurrenceConfig['ordinal']) && isset($this->recurrenceConfig['day'])) {
            $ordinal = $this->recurrenceConfig['ordinal'];
            $day = $this->recurrenceConfig['day'];
            return "Monthly on the {$ordinal} {$day}";
        }
        
        return 'Monthly';
    }
}
