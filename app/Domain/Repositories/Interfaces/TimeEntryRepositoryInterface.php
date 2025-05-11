<?php

namespace App\Domain\Repositories\Interfaces;

use App\Domain\Entities\TimeEntry;
use App\Domain\Entities\User;
use App\Domain\Entities\Organization;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

interface TimeEntryRepositoryInterface
{
    /**
     * Find a time entry by its ID.
     *
     * @param string $id
     * @return TimeEntry|null
     */
    public function findById(string $id): ?TimeEntry;
    
    /**
     * Find the active time entry for a user.
     *
     * @param int $userId
     * @return TimeEntry|null
     */
    public function findActiveForUser(int $userId): ?TimeEntry;
    
    /**
     * Save a time entry to the repository.
     *
     * @param TimeEntry $timeEntry
     * @return TimeEntry
     */
    public function save(TimeEntry $timeEntry): TimeEntry;
    
    /**
     * Create a new time entry.
     *
     * @param array $data
     * @return TimeEntry
     */
    public function create(array $data): TimeEntry;
    
    /**
     * Find time entries for a user within a date range.
     *
     * @param int $userId
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return array
     */
    public function findByUserAndDateRange(int $userId, Carbon $startDate, Carbon $endDate): array;
    
    /**
     * Find time entries for an organization within a date range.
     *
     * @param string $organizationId
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @param array $filters Additional filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function findByOrganizationAndDateRange(
        string $organizationId, 
        Carbon $startDate, 
        Carbon $endDate,
        array $filters = [],
        int $perPage = 15
    ): LengthAwarePaginator;
    
    /**
     * Find time entries pending approval.
     *
     * @param string $organizationId
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function findPendingApproval(string $organizationId, int $perPage = 15): LengthAwarePaginator;
    
    /**
     * Calculate total hours worked by a user within a date range.
     *
     * @param int $userId
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return float Hours worked
     */
    public function calculateHoursWorked(int $userId, Carbon $startDate, Carbon $endDate): float;
    
    /**
     * Delete a time entry.
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}
