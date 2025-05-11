<?php

namespace App\Domain\Repositories\Interfaces;

use App\Domain\Entities\ClassSchedule;
use DateTime;
use Illuminate\Support\Collection;

interface ClassScheduleRepositoryInterface
{
    /**
     * Find a class schedule by its ID.
     *
     * @param string $id
     * @return ClassSchedule|null
     */
    public function findById(string $id): ?ClassSchedule;

    /**
     * Find a class schedule by its name.
     *
     * @param string $name
     * @return ClassSchedule|null
     */
    public function findByName(string $name): ?ClassSchedule;

    /**
     * Find all class schedules that match the given criteria.
     *
     * @param array $criteria Criteria to filter by (e.g. ['gender_restriction' => 'male', 'is_active' => true])
     * @return Collection
     */
    public function findAll(array $criteria = []): Collection;

    /**
     * Save a class schedule.
     *
     * @param ClassSchedule $classSchedule
     * @return ClassSchedule
     */
    public function save(ClassSchedule $classSchedule): ClassSchedule;

    /**
     * Delete a class schedule.
     *
     * @param ClassSchedule $classSchedule
     * @return bool
     */
    public function delete(ClassSchedule $classSchedule): bool;

    /**
     * Find active class schedules within a date range.
     *
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @param array $criteria
     * @return Collection
     */
    public function findActiveInDateRange(DateTime $startDate, DateTime $endDate, array $criteria = []): Collection;

    /**
     * Find class schedules suitable for a given gender.
     *
     * @param string $gender
     * @param bool $activeOnly
     * @return Collection
     */
    public function findByGenderRestriction(string $gender, bool $activeOnly = true): Collection;
}
