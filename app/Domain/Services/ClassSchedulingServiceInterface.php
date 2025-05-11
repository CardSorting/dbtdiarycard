<?php

namespace App\Domain\Services;

use App\Domain\Entities\ClassInstance;
use App\Domain\Entities\ClassSchedule;
use App\Domain\Entities\Client;
use DateTime;
use Illuminate\Support\Collection;

interface ClassSchedulingServiceInterface
{
    /**
     * Create a new class schedule.
     *
     * @param array $data
     * @return ClassSchedule
     */
    public function createClassSchedule(array $data): ClassSchedule;

    /**
     * Update an existing class schedule.
     *
     * @param string $scheduleId
     * @param array $data
     * @return ClassSchedule
     */
    public function updateClassSchedule(string $scheduleId, array $data): ClassSchedule;

    /**
     * Delete a class schedule and its instances.
     *
     * @param string $scheduleId
     * @return bool
     */
    public function deleteClassSchedule(string $scheduleId): bool;

    /**
     * Generate class instances for a schedule between the given dates.
     *
     * @param ClassSchedule $schedule
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @return Collection A collection of ClassInstance entities that were created
     */
    public function generateClassInstances(ClassSchedule $schedule, DateTime $startDate, DateTime $endDate): Collection;

    /**
     * Regenerate class instances after a schedule has been updated.
     * This method should handle existing instances appropriately.
     *
     * @param ClassSchedule $schedule
     * @param DateTime $fromDate
     * @param DateTime $toDate
     * @param bool $cancelExisting Whether to cancel existing instances that no longer match the schedule
     * @return Collection A collection of ClassInstance entities that were created or updated
     */
    public function regenerateClassInstances(ClassSchedule $schedule, DateTime $fromDate, DateTime $toDate, bool $cancelExisting = true): Collection;

    /**
     * Cancel a specific class instance.
     *
     * @param string $instanceId
     * @return ClassInstance
     */
    public function cancelClassInstance(string $instanceId): ClassInstance;

    /**
     * Uncancel a previously canceled class instance.
     *
     * @param string $instanceId
     * @return ClassInstance
     */
    public function uncancelClassInstance(string $instanceId): ClassInstance;

    /**
     * Get available class instances for a client based on gender and residential status.
     *
     * @param Client $client
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @return Collection A collection of ClassInstance entities available for the client
     */
    public function getAvailableClassesForClient(Client $client, DateTime $startDate, DateTime $endDate): Collection;

    /**
     * Get classes scheduled for today.
     *
     * @param string|null $gender Filter by gender restriction (male, female, or null for all)
     * @param bool $includeCompleted Whether to include classes that have already ended
     * @return Collection
     */
    public function getTodayClasses(?string $gender = null, bool $includeCompleted = false): Collection;

    /**
     * Get classes scheduled for a specific week.
     *
     * @param DateTime $weekStartDate The start date of the week
     * @param string|null $gender Filter by gender restriction
     * @return Collection
     */
    public function getWeeklySchedule(DateTime $weekStartDate, ?string $gender = null): Collection;

    /**
     * Find overlapping class schedules for a given time period.
     *
     * @param DateTime $startTime
     * @param DateTime $endTime
     * @param string|null $excludeScheduleId Schedule ID to exclude from the check
     * @return Collection
     */
    public function findOverlappingSchedules(DateTime $startTime, DateTime $endTime, ?string $excludeScheduleId = null): Collection;
}
