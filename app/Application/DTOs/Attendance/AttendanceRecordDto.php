<?php

namespace App\Application\DTOs\Attendance;

use App\Domain\Entities\AttendanceRecord;
use App\Domain\Enums\ActivityType;

class AttendanceRecordDto
{
    public string $id;
    public string $clientId;
    public string $clientName;
    public ?string $classInstanceId;
    public ?string $className;
    public string $recordedById;
    public string $recordedByName;
    public string $startTime;
    public ?string $endTime;
    public string $activityType;
    public ?string $location;
    public ?string $notes;
    public string $createdAt;
    public string $updatedAt;
    public ?int $durationInMinutes;
    public bool $isOngoing;

    /**
     * Create a new DTO from an AttendanceRecord entity.
     *
     * @param AttendanceRecord $attendanceRecord
     * @return self
     */
    public static function fromEntity(AttendanceRecord $attendanceRecord): self
    {
        $dto = new self();
        $dto->id = $attendanceRecord->id;
        $dto->clientId = $attendanceRecord->client_id;
        $dto->clientName = $attendanceRecord->client->user->name ?? 'Unknown';
        $dto->classInstanceId = $attendanceRecord->class_instance_id;
        $dto->className = $attendanceRecord->classInstance->name ?? null;
        $dto->recordedById = $attendanceRecord->recorded_by_id;
        $dto->recordedByName = $attendanceRecord->recordedBy->user->name ?? 'Unknown';
        $dto->startTime = $attendanceRecord->start_time->format('Y-m-d H:i:s');
        $dto->endTime = $attendanceRecord->end_time?->format('Y-m-d H:i:s');
        $dto->activityType = $attendanceRecord->activity_type->value;
        $dto->location = $attendanceRecord->location;
        $dto->notes = $attendanceRecord->notes;
        $dto->createdAt = $attendanceRecord->created_at->format('Y-m-d H:i:s');
        $dto->updatedAt = $attendanceRecord->updated_at->format('Y-m-d H:i:s');
        $dto->durationInMinutes = $attendanceRecord->getDurationInMinutesAttribute();
        $dto->isOngoing = $attendanceRecord->isOngoing();

        return $dto;
    }

    /**
     * Convert an array of AttendanceRecord entities to an array of DTOs.
     *
     * @param array|\Illuminate\Support\Collection $attendanceRecords
     * @return array
     */
    public static function fromEntities($attendanceRecords): array
    {
        $dtos = [];
        
        foreach ($attendanceRecords as $attendanceRecord) {
            $dtos[] = self::fromEntity($attendanceRecord);
        }
        
        return $dtos;
    }

    /**
     * Get a formatted date for the attendance record.
     *
     * @param string $format
     * @return string
     */
    public function getFormattedDate(string $format = 'l, F j, Y'): string
    {
        return date($format, strtotime($this->startTime));
    }

    /**
     * Get a formatted time range for the attendance record.
     *
     * @param string $format
     * @return string
     */
    public function getFormattedTimeRange(string $format = 'g:i A'): string
    {
        $start = date($format, strtotime($this->startTime));
        
        if ($this->isOngoing) {
            return "$start - Ongoing";
        }
        
        $end = date($format, strtotime($this->endTime));
        return "$start - $end";
    }

    /**
     * Get a user-friendly display of the activity type.
     *
     * @return string
     */
    public function getActivityTypeDisplay(): string
    {
        $type = ActivityType::from($this->activityType);
        
        return match ($type) {
            ActivityType::ClassSession => 'Class',
            ActivityType::Isolation => 'Isolation',
            ActivityType::Therapy => 'Therapy',
            ActivityType::GroupTherapy => 'Group Therapy',
            ActivityType::Recreation => 'Recreation',
            ActivityType::Meal => 'Meal',
            ActivityType::Medical => 'Medical',
            ActivityType::Other => 'Other',
        };
    }

    /**
     * Get status of the attendance record.
     *
     * @return string
     */
    public function getStatus(): string
    {
        if ($this->isOngoing) {
            return 'Ongoing';
        }
        
        return 'Completed';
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
     * @return string|null
     */
    public function getEndTimeOnly(): ?string
    {
        if (!$this->endTime) {
            return null;
        }
        
        return date('H:i', strtotime($this->endTime));
    }
}
