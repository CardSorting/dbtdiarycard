<?php

namespace App\Application\DTOs\ClassInstance;

use App\Domain\Entities\ClassInstance;
use App\Domain\Enums\GenderRestriction;

class ClassInstanceDto
{
    public string $id;
    public string $classScheduleId;
    public string $name;
    public ?string $description;
    public ?string $location;
    public string $genderRestriction;
    public string $startTime;
    public string $endTime;
    public bool $isCanceled;
    public string $createdAt;
    public string $updatedAt;
    public string $formattedDate;
    public string $formattedTimeRange;
    public int $durationInMinutes;
    public int $attendeeCount;
    public bool $isPast;
    public bool $isInProgress;
    public bool $isFuture;

    /**
     * Create a new DTO from a ClassInstance entity.
     *
     * @param ClassInstance $classInstance
     * @return self
     */
    public static function fromEntity(ClassInstance $classInstance): self
    {
        $dto = new self();
        $dto->id = $classInstance->id;
        $dto->classScheduleId = $classInstance->class_schedule_id;
        $dto->name = $classInstance->name;
        $dto->description = $classInstance->description;
        $dto->location = $classInstance->location;
        $dto->genderRestriction = $classInstance->gender_restriction->value;
        $dto->startTime = $classInstance->start_time->format('Y-m-d H:i:s');
        $dto->endTime = $classInstance->end_time->format('Y-m-d H:i:s');
        $dto->isCanceled = $classInstance->is_canceled;
        $dto->createdAt = $classInstance->created_at->format('Y-m-d H:i:s');
        $dto->updatedAt = $classInstance->updated_at->format('Y-m-d H:i:s');
        $dto->formattedDate = $classInstance->getFormattedDate();
        $dto->formattedTimeRange = $classInstance->getFormattedTimeRange();
        $dto->durationInMinutes = $classInstance->getDurationInMinutes();
        $dto->attendeeCount = $classInstance->getAttendeeCount();
        $dto->isPast = $classInstance->isPast();
        $dto->isInProgress = $classInstance->isInProgress();
        $dto->isFuture = $classInstance->isFuture();

        return $dto;
    }

    /**
     * Convert an array of ClassInstance entities to an array of DTOs.
     *
     * @param array|\Illuminate\Support\Collection $classInstances
     * @return array
     */
    public static function fromEntities($classInstances): array
    {
        $dtos = [];
        
        foreach ($classInstances as $classInstance) {
            $dtos[] = self::fromEntity($classInstance);
        }
        
        return $dtos;
    }

    /**
     * Get a user-friendly status string.
     *
     * @return string
     */
    public function getStatusDisplay(): string
    {
        if ($this->isCanceled) {
            return 'Canceled';
        }
        
        if ($this->isPast) {
            return 'Completed';
        }
        
        if ($this->isInProgress) {
            return 'In progress';
        }
        
        return 'Upcoming';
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
     * Get start time formatted for date input.
     *
     * @return string
     */
    public function getStartTimeForDateInput(): string
    {
        return date('Y-m-d\TH:i', strtotime($this->startTime));
    }

    /**
     * Get end time formatted for date input.
     *
     * @return string
     */
    public function getEndTimeForDateInput(): string
    {
        return date('Y-m-d\TH:i', strtotime($this->endTime));
    }

    /**
     * Get date only as Y-m-d.
     *
     * @return string
     */
    public function getDateOnly(): string
    {
        return date('Y-m-d', strtotime($this->startTime));
    }

    /**
     * Get time only for start time.
     *
     * @return string
     */
    public function getStartTimeOnly(): string
    {
        return date('H:i', strtotime($this->startTime));
    }

    /**
     * Get time only for end time.
     *
     * @return string
     */
    public function getEndTimeOnly(): string
    {
        return date('H:i', strtotime($this->endTime));
    }
}
