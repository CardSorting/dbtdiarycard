<?php

namespace App\Domain\Services;

use App\Domain\Entities\AttendanceRecord;
use App\Domain\Entities\ClassInstance;
use App\Domain\Entities\Client;
use App\Domain\Entities\User;
use DateTime;
use Illuminate\Support\Collection;

interface AttendanceServiceInterface
{
    /**
     * Record a client's attendance at a class.
     *
     * @param Client $client
     * @param ClassInstance $classInstance
     * @param User $recordedBy
     * @param array $attributes Additional attributes for the attendance record
     * @return AttendanceRecord
     */
    public function recordAttendance(Client $client, ClassInstance $classInstance, User $recordedBy, array $attributes = []): AttendanceRecord;

    /**
     * Get all attendees for a specific class instance.
     *
     * @param ClassInstance $classInstance
     * @return Collection Collection of Client entities
     */
    public function getAttendanceForClass(ClassInstance $classInstance): Collection;

    /**
     * Get attendance history for a specific client.
     *
     * @param Client $client
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @return Collection Collection of AttendanceRecord entities
     */
    public function getClientAttendanceHistory(Client $client, DateTime $startDate, DateTime $endDate): Collection;

    /**
     * Get attendance statistics for a specific class over time.
     *
     * @param string $classScheduleId The ID of the class schedule
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @return array Statistics including attendance counts, trends, etc.
     */
    public function getClassAttendanceStatistics(string $classScheduleId, DateTime $startDate, DateTime $endDate): array;

    /**
     * Check if a client is eligible to attend a class.
     *
     * @param Client $client
     * @param ClassInstance $classInstance
     * @return bool
     */
    public function isClientEligibleForClass(Client $client, ClassInstance $classInstance): bool;

    /**
     * Check if a client has already been marked as attending a class.
     *
     * @param Client $client
     * @param ClassInstance $classInstance
     * @return bool
     */
    public function hasClientAttendedClass(Client $client, ClassInstance $classInstance): bool;

    /**
     * Remove a client's attendance record for a specific class.
     *
     * @param Client $client
     * @param ClassInstance $classInstance
     * @return bool
     */
    public function removeAttendance(Client $client, ClassInstance $classInstance): bool;

    /**
     * Get attendance records for all residential clients, optionally filtered by gender.
     *
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @param string|null $gender Male, female, or null for all
     * @return Collection
     */
    public function getResidentialClientAttendance(DateTime $startDate, DateTime $endDate, ?string $gender = null): Collection;

    /**
     * Get attendance records grouped by client gender.
     *
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @return array An array with keys 'male' and 'female', each containing a collection of attendance records
     */
    public function getAttendanceByGender(DateTime $startDate, DateTime $endDate): array;

    /**
     * Get clients who have not attended any classes in the given date range.
     *
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @param string|null $gender Optional filter by gender
     * @param bool $residentialOnly Whether to include only residential clients
     * @return Collection Collection of Client entities
     */
    public function getClientsWithNoAttendance(DateTime $startDate, DateTime $endDate, ?string $gender = null, bool $residentialOnly = true): Collection;
}
