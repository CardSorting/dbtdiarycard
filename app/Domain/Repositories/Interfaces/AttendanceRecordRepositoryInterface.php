<?php

namespace App\Domain\Repositories\Interfaces;

use App\Domain\Entities\AttendanceRecord;
use App\Domain\Entities\ClassInstance;
use App\Domain\Entities\Client;
use App\Domain\Enums\ActivityType;
use DateTime;
use Illuminate\Support\Collection;

interface AttendanceRecordRepositoryInterface
{
    /**
     * Find an attendance record by its ID.
     *
     * @param string $id
     * @return AttendanceRecord|null
     */
    public function findById(string $id): ?AttendanceRecord;

    /**
     * Find all attendance records for a specific client.
     *
     * @param string $clientId
     * @return Collection
     */
    public function findByClient(string $clientId): Collection;

    /**
     * Find all attendance records for a specific class instance.
     *
     * @param string $classInstanceId
     * @return Collection
     */
    public function findByClassInstance(string $classInstanceId): Collection;

    /**
     * Find attendance records within a date range.
     *
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @return Collection
     */
    public function findByDateRange(DateTime $startDate, DateTime $endDate): Collection;

    /**
     * Find attendance records by client and date range.
     *
     * @param string $clientId
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @return Collection
     */
    public function findByClientAndDateRange(string $clientId, DateTime $startDate, DateTime $endDate): Collection;

    /**
     * Find attendance records by activity type.
     *
     * @param ActivityType $activityType
     * @param DateTime|null $startDate
     * @param DateTime|null $endDate
     * @return Collection
     */
    public function findByActivityType(ActivityType $activityType, ?DateTime $startDate = null, ?DateTime $endDate = null): Collection;

    /**
     * Check if a client has attended a specific class instance.
     *
     * @param string $clientId
     * @param string $classInstanceId
     * @return bool
     */
    public function hasClientAttendedClass(string $clientId, string $classInstanceId): bool;

    /**
     * Get a count of attendance records matching the criteria.
     *
     * @param array $criteria
     * @return int
     */
    public function countByCriteria(array $criteria): int;

    /**
     * Get attendance records for residential clients only.
     *
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @param string|null $gender Filter by gender (male, female, or null for all)
     * @return Collection
     */
    public function findForResidentialClients(DateTime $startDate, DateTime $endDate, ?string $gender = null): Collection;

    /**
     * Record attendance for a client at a class.
     *
     * @param Client $client
     * @param ClassInstance $classInstance
     * @param string $recordedById
     * @param array $attributes Any additional attributes
     * @return AttendanceRecord
     */
    public function recordClassAttendance(Client $client, ClassInstance $classInstance, string $recordedById, array $attributes = []): AttendanceRecord;

    /**
     * Save an attendance record.
     *
     * @param AttendanceRecord $attendanceRecord
     * @return AttendanceRecord
     */
    public function save(AttendanceRecord $attendanceRecord): AttendanceRecord;

    /**
     * Delete an attendance record.
     *
     * @param AttendanceRecord $attendanceRecord
     * @return bool
     */
    public function delete(AttendanceRecord $attendanceRecord): bool;
}
