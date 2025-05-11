<?php

namespace App\Application\DTOs\TimeEntry;

use App\Domain\Entities\TimeEntry;
use Carbon\Carbon;

class TimeClockStatusDto
{
    /**
     * Whether the user is currently clocked in.
     *
     * @var bool
     */
    public bool $isClockedIn;

    /**
     * The active time entry, if any.
     *
     * @var TimeEntry|null
     */
    public ?TimeEntry $activeTimeEntry;

    /**
     * When the user clocked in, if applicable.
     *
     * @var Carbon|null
     */
    public ?Carbon $clockInTime;

    /**
     * The duration of the current time entry in seconds, if applicable.
     *
     * @var int|null
     */
    public ?int $currentDurationSeconds;

    /**
     * The organization ID for the active time entry, if any.
     *
     * @var string|null
     */
    public ?string $organizationId;

    /**
     * Create a new time clock status DTO.
     *
     * @param bool $isClockedIn
     * @param TimeEntry|null $activeTimeEntry
     */
    public function __construct(bool $isClockedIn, ?TimeEntry $activeTimeEntry = null)
    {
        $this->isClockedIn = $isClockedIn;
        $this->activeTimeEntry = $activeTimeEntry;
        $this->clockInTime = $activeTimeEntry?->clock_in;
        $this->organizationId = $activeTimeEntry?->organization_id;
        
        // Calculate duration if clocked in
        if ($isClockedIn && $activeTimeEntry) {
            $this->currentDurationSeconds = $activeTimeEntry->calculateDuration();
        } else {
            $this->currentDurationSeconds = null;
        }
    }

    /**
     * Get current duration formatted as HH:MM:SS.
     *
     * @return string|null
     */
    public function getFormattedDuration(): ?string
    {
        if ($this->currentDurationSeconds === null) {
            return null;
        }

        $hours = floor($this->currentDurationSeconds / 3600);
        $minutes = floor(($this->currentDurationSeconds % 3600) / 60);
        $seconds = $this->currentDurationSeconds % 60;

        return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }

    /**
     * Convert this DTO to an array.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'is_clocked_in' => $this->isClockedIn,
            'clock_in_time' => $this->clockInTime?->toDateTimeString(),
            'current_duration_seconds' => $this->currentDurationSeconds,
            'formatted_duration' => $this->getFormattedDuration(),
            'organization_id' => $this->organizationId,
            'time_entry_id' => $this->activeTimeEntry?->id,
        ];
    }
}
