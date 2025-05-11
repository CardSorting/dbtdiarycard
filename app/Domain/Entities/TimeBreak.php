<?php

namespace App\Domain\Entities;

use App\Domain\Enums\BreakType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class TimeBreak extends Model
{
    use HasUuids;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'breaks';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'time_entry_id',
        'start_time',
        'end_time',
        'duration_minutes',
        'break_type',
        'is_paid',
        'notes',
        'created_by_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'break_type' => BreakType::class,
        'is_paid' => 'boolean',
    ];

    /**
     * Get the time entry that this break belongs to.
     */
    public function timeEntry(): BelongsTo
    {
        return $this->belongsTo(TimeEntry::class);
    }

    /**
     * Get the user who created this break entry.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    /**
     * Calculate the duration of this break in minutes.
     * If the break is still active, calculates against current time.
     *
     * @return int
     */
    public function calculateDuration(): int
    {
        if (!$this->end_time) {
            // Break is still active, calculate against current time
            return Carbon::now()->diffInMinutes($this->start_time);
        }

        return $this->end_time->diffInMinutes($this->start_time);
    }

    /**
     * End the break and set the end time to now.
     *
     * @return self
     */
    public function endBreak(): self
    {
        $this->end_time = Carbon::now();
        $this->duration_minutes = $this->calculateDuration();
        $this->save();
        
        return $this;
    }

    /**
     * Check if this break is still active.
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->end_time === null;
    }

    /**
     * Check if this break exceeds the recommended or legally required duration.
     * For example, a meal break might be required to be at least 30 minutes.
     *
     * @return bool
     */
    public function isCompliant(): bool
    {
        // For now, just check if the break meets the minimum required time
        $minimumMinutes = $this->break_type->getDefaultDuration();
        
        // If break is still active, we can't determine compliance yet
        if ($this->isActive()) {
            return true;
        }
        
        return $this->duration_minutes >= $minimumMinutes;
    }

    /**
     * Format the break duration for display.
     *
     * @return string
     */
    public function getFormattedDuration(): string
    {
        $minutes = $this->isActive() ? $this->calculateDuration() : $this->duration_minutes;
        
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        
        if ($hours > 0) {
            return sprintf('%d:%02d hours', $hours, $remainingMinutes);
        }
        
        return sprintf('%d minutes', $minutes);
    }
}
