<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Entities\TimeEntry;
use App\Domain\Enums\TimeEntryStatus;
use App\Domain\Repositories\Interfaces\TimeEntryRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class TimeEntryRepository implements TimeEntryRepositoryInterface
{
    /**
     * Find a time entry by its ID.
     *
     * @param string $id
     * @return TimeEntry|null
     */
    public function findById(string $id): ?TimeEntry
    {
        return TimeEntry::find($id);
    }
    
    /**
     * Find the active time entry for a user.
     *
     * @param int $userId
     * @return TimeEntry|null
     */
    public function findActiveForUser(int $userId): ?TimeEntry
    {
        return TimeEntry::where('user_id', $userId)
            ->where('status', TimeEntryStatus::Active)
            ->whereNull('clock_out')
            ->latest('clock_in')
            ->first();
    }
    
    /**
     * Save a time entry to the repository.
     *
     * @param TimeEntry $timeEntry
     * @return TimeEntry
     */
    public function save(TimeEntry $timeEntry): TimeEntry
    {
        $timeEntry->save();
        return $timeEntry;
    }
    
    /**
     * Create a new time entry.
     *
     * @param array $data
     * @return TimeEntry
     */
    public function create(array $data): TimeEntry
    {
        return TimeEntry::create($data);
    }
    
    /**
     * Find time entries for a user within a date range.
     *
     * @param int $userId
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return array
     */
    public function findByUserAndDateRange(int $userId, Carbon $startDate, Carbon $endDate): array
    {
        return TimeEntry::where('user_id', $userId)
            ->where(function ($query) use ($startDate, $endDate) {
                // Find entries where clock_in is within range or
                // clock_out is within range or
                // entry spans the entire range (clock_in before start and clock_out after end)
                $query->whereBetween('clock_in', [$startDate, $endDate])
                    ->orWhereBetween('clock_out', [$startDate, $endDate])
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->where('clock_in', '<', $startDate)
                          ->where(function ($inner) use ($endDate) {
                              $inner->where('clock_out', '>', $endDate)
                                  ->orWhereNull('clock_out');
                          });
                    });
            })
            ->orderBy('clock_in')
            ->get()
            ->toArray();
    }
    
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
    ): LengthAwarePaginator {
        $query = TimeEntry::where('organization_id', $organizationId)
            ->where(function ($query) use ($startDate, $endDate) {
                // Similar date range logic as above
                $query->whereBetween('clock_in', [$startDate, $endDate])
                    ->orWhereBetween('clock_out', [$startDate, $endDate])
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->where('clock_in', '<', $startDate)
                          ->where(function ($inner) use ($endDate) {
                              $inner->where('clock_out', '>', $endDate)
                                  ->orWhereNull('clock_out');
                          });
                    });
            });
        
        // Apply additional filters
        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }
        
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        
        return $query->orderBy('clock_in', 'desc')->paginate($perPage);
    }
    
    /**
     * Find time entries pending approval.
     *
     * @param string $organizationId
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function findPendingApproval(string $organizationId, int $perPage = 15): LengthAwarePaginator
    {
        return TimeEntry::where('organization_id', $organizationId)
            ->where('status', TimeEntryStatus::PendingApproval)
            ->orderBy('updated_at', 'desc')
            ->paginate($perPage);
    }
    
    /**
     * Calculate total hours worked by a user within a date range.
     *
     * @param int $userId
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return float Hours worked
     */
    public function calculateHoursWorked(int $userId, Carbon $startDate, Carbon $endDate): float
    {
        $entries = $this->findByUserAndDateRange($userId, $startDate, $endDate);
        
        $totalSeconds = 0;
        foreach ($entries as $entry) {
            // Convert array entry back to a model for calculation
            $timeEntry = new TimeEntry((array)$entry);
            
            // Set timestamps
            $timeEntry->clock_in = new Carbon($entry['clock_in']);
            $timeEntry->clock_out = $entry['clock_out'] ? new Carbon($entry['clock_out']) : null;
            
            $totalSeconds += $timeEntry->calculateDuration();
        }
        
        // Convert seconds to hours
        return round($totalSeconds / 3600, 2);
    }
    
    /**
     * Delete a time entry.
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $timeEntry = $this->findById($id);
        
        if (!$timeEntry) {
            return false;
        }
        
        return $timeEntry->delete();
    }
}
