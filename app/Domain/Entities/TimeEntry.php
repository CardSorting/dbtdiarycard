<?php

namespace App\Domain\Entities;

use App\Domain\Enums\BreakType;
use App\Domain\Enums\TimeEntryStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class TimeEntry extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'organization_id',
        'clock_in',
        'clock_out',
        'notes',
        'status',
        'created_by_id',
        'ip_address',
        'geo_location',
        'approved_by_id',
        'approved_at',
        'original_clock_in',
        'original_clock_out',
        'modification_reason',
        'is_overtime',
        'work_type_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'clock_in' => 'datetime',
        'clock_out' => 'datetime',
        'approved_at' => 'datetime',
        'original_clock_in' => 'datetime',
        'original_clock_out' => 'datetime',
        'status' => TimeEntryStatus::class,
        'geo_location' => 'json',
        'is_overtime' => 'boolean',
    ];

    /**
     * Get the user that owns this time entry.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the organization this time entry belongs to.
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Get the user who created or modified this time entry.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
    
    /**
     * Get the user who approved this time entry.
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_id');
    }
    
    /**
     * Get the breaks associated with this time entry.
     */
    public function breaks(): HasMany
    {
        return $this->hasMany(TimeBreak::class);
    }
    
    /**
     * Get the active break for this time entry, if any.
     */
    public function activeBreak()
    {
        return $this->breaks()->whereNull('end_time')->first();
    }

    /**
     * Calculate the duration of this time entry.
     *
     * @return int Duration in seconds
     */
    public function calculateDuration(): int
    {
        if (!$this->clock_out) {
            // If still clocked in, calculate against current time
            return Carbon::now()->diffInSeconds($this->clock_in);
        }

        return $this->clock_out->diffInSeconds($this->clock_in);
    }

    /**
     * Get the formatted duration of this time entry.
     *
     * @param string $format Format to return (seconds, minutes, hours, formatted)
     * @return mixed Duration in the requested format
     */
    public function getDuration(string $format = 'seconds')
    {
        $seconds = $this->calculateDuration();

        return match ($format) {
            'seconds' => $seconds,
            'minutes' => round($seconds / 60, 2),
            'hours' => round($seconds / 3600, 2),
            'formatted' => $this->formatDuration($seconds),
            default => $seconds,
        };
    }

    /**
     * Format duration in seconds to a human-readable format.
     *
     * @param int $seconds
     * @return string
     */
    private function formatDuration(int $seconds): string
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;

        return sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
    }

    /**
     * Check if this time entry is currently active (user is clocked in).
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->status === TimeEntryStatus::Active && $this->clock_out === null;
    }

    /**
     * Clock out the user for this time entry.
     *
     * @param Carbon|null $clockOutTime The time to clock out (defaults to now)
     * @param string|null $ipAddress The IP address of the request
     * @param array|null $geoLocation Optional geolocation data
     * @return self
     */
    public function clockOut(?Carbon $clockOutTime = null, ?string $ipAddress = null, ?array $geoLocation = null): self
    {
        $this->clock_out = $clockOutTime ?? Carbon::now();
        $this->status = TimeEntryStatus::Completed;
        
        if ($ipAddress) {
            $this->ip_address = $ipAddress;
        }
        
        if ($geoLocation) {
            $this->geo_location = $geoLocation;
        }
        
        $this->save();
        
        return $this;
    }

    /**
     * Modify this time entry.
     *
     * @param array $data The data to update
     * @param int $modifiedBy User ID of who modified the entry
     * @param bool $requiresApproval Whether this modification requires approval
     * @return self
     */
    public function modify(array $data, int $modifiedBy, bool $requiresApproval = true): self
    {
        // Store original values for audit purposes
        $this->original_clock_in = $this->clock_in;
        $this->original_clock_out = $this->clock_out;
        
        foreach ($data as $key => $value) {
            if (in_array($key, $this->fillable) && $key !== 'status') {
                $this->$key = $value;
            }
        }
        
        $this->created_by_id = $modifiedBy;
        $this->status = $requiresApproval ? TimeEntryStatus::PendingApproval : TimeEntryStatus::Modified;
        
        $this->save();
        
        return $this;
    }

    /**
     * Approve a modification to this time entry.
     *
     * @param int $approvedBy User ID of who approved the modification
     * @return self
     */
    public function approve(int $approvedBy): self
    {
        if ($this->status === TimeEntryStatus::PendingApproval) {
            $this->status = TimeEntryStatus::Approved;
            $this->approved_by_id = $approvedBy;
            $this->approved_at = Carbon::now();
            $this->save();
        }
        
        return $this;
    }

    /**
     * Reject a modification to this time entry.
     *
     * @param string $reason The reason for rejection
     * @param int $rejectedBy User ID of who rejected the modification
     * @return self
     */
    public function reject(string $reason, int $rejectedBy): self
    {
        if ($this->status === TimeEntryStatus::PendingApproval) {
            // Restore original values
            $this->clock_in = $this->original_clock_in;
            $this->clock_out = $this->original_clock_out;
            
            $this->status = TimeEntryStatus::Rejected;
            $this->modification_reason = $reason;
            $this->created_by_id = $rejectedBy;
            $this->save();
        }
        
        return $this;
    }
    
    /**
     * Start a break for this time entry.
     *
     * @param BreakType $breakType The type of break
     * @param int $createdById User ID of who created the break
     * @param string|null $notes Optional notes for this break
     * @return TimeBreak
     */
    public function startBreak(BreakType $breakType, int $createdById, ?string $notes = null): TimeBreak
    {
        // Check if there's already an active break
        if ($this->activeBreak()) {
            throw new \Exception("Cannot start a new break while another break is active.");
        }
        
        // Check if the time entry is active
        if (!$this->isActive()) {
            throw new \Exception("Cannot start a break for an inactive time entry.");
        }
        
        // Create a new break
        return TimeBreak::create([
            'time_entry_id' => $this->id,
            'start_time' => Carbon::now(),
            'break_type' => $breakType,
            'is_paid' => $breakType->isPaid(),
            'notes' => $notes,
            'created_by_id' => $createdById
        ]);
    }
    
    /**
     * End the active break for this time entry, if any.
     *
     * @return TimeBreak|null The ended break, or null if no active break
     */
    public function endBreak(): ?TimeBreak
    {
        $activeBreak = $this->activeBreak();
        
        if ($activeBreak) {
            return $activeBreak->endBreak();
        }
        
        return null;
    }
}
