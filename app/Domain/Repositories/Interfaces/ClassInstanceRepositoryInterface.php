<?php

namespace App\Domain\Repositories\Interfaces;

use App\Domain\Entities\ClassInstance;
use App\Domain\Entities\Client;
use DateTime;
use Illuminate\Support\Collection;

interface ClassInstanceRepositoryInterface
{
    /**
     * Find a class instance by its ID.
     *
     * @param string $id
     * @return ClassInstance|null
     */
    public function findById(string $id): ?ClassInstance;

    /**
     * Find all class instances for a specific class schedule.
     *
     * @param string $scheduleId
     * @return Collection
     */
    public function findBySchedule(string $scheduleId): Collection;

    /**
     * Find class instances within a date range.
     *
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @param array $criteria Additional criteria to filter by
     * @return Collection
     */
    public function findByDateRange(DateTime $startDate, DateTime $endDate, array $criteria = []): Collection;

    /**
     * Find all upcoming class instances for a given date range.
     *
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @param bool $includeCanceled Whether to include canceled classes
     * @return Collection
     */
    public function findUpcoming(DateTime $startDate, DateTime $endDate, bool $includeCanceled = false): Collection;

    /**
     * Find class instances available for a specific client based on gender and other restrictions.
     *
     * @param Client $client
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @return Collection
     */
    public function findAvailableForClient(Client $client, DateTime $startDate, DateTime $endDate): Collection;

    /**
     * Save a class instance.
     *
     * @param ClassInstance $classInstance
     * @return ClassInstance
     */
    public function save(ClassInstance $classInstance): ClassInstance;

    /**
     * Save multiple class instances.
     *
     * @param array $classInstances
     * @return Collection
     */
    public function saveMany(array $classInstances): Collection;

    /**
     * Delete a class instance.
     *
     * @param ClassInstance $classInstance
     * @return bool
     */
    public function delete(ClassInstance $classInstance): bool;

    /**
     * Find class instances by gender restriction.
     * 
     * @param string $genderRestriction
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @return Collection
     */
    public function findByGenderRestriction(string $genderRestriction, DateTime $startDate, DateTime $endDate): Collection;

    /**
     * Get current and upcoming classes happening today.
     * 
     * @return Collection
     */
    public function findTodayClasses(): Collection;
}
