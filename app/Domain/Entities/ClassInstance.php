<?php

namespace App\Domain\Entities;

use App\Domain\Enums\GenderRestriction;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use DateTime;

class ClassInstance extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'class_schedule_id',
        'name',
        'description',
        'location',
        'gender_restriction',
        'start_time',
        'end_time',
        'is_canceled',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'gender_restriction' => GenderRestriction::class,
        'is_canceled' => 'boolean',
    ];

    /**
     * Get the class schedule this instance belongs to.
     */
    public function classSchedule(): BelongsTo
    {
        return $this->belongsTo(ClassSchedule::class);
    }

    /**
     * Get the attendance records for this class instance.
     */
    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    /**
     * Check if this class instance is in the past.
     */
    public function isPast(): bool
    {
        return $this->end_time < now();
    }

    /**
     * Check if this class instance is currently in progress.
     */
    public function isInProgress(): bool
    {
        $now = now();
        return $this->start_time <= $now && $this->end_time >= $now;
    }

    /**
     * Check if this class instance is in the future.
     */
    public function isFuture(): bool
    {
        return $this->start_time > now();
    }

    /**
     * Cancel this class instance.
     */
    public function cancel(): self
    {
        $this->is_canceled = true;
        $this->save();
        
        return $this;
    }

    /**
     * Uncancel this class instance.
     */
    public function uncancel(): self
    {
        $this->is_canceled = false;
        $this->save();
        
        return $this;
    }

    /**
     * Get the duration of this class in minutes.
     */
    public function getDurationInMinutes(): int
    {
        return $this->start_time->diffInMinutes($this->end_time);
    }

    /**
     * Check if a client can attend this class based on gender restrictions.
     */
    public function canAttend(Client $client): bool
    {
        // If the class is canceled, nobody can attend
        if ($this->is_canceled) {
            return false;
        }
        
        // If gender restriction is 'All', any client can attend
        if ($this->gender_restriction === GenderRestriction::All) {
            return true;
        }
        
        // Clients can only attend classes for their gender
        return (string) $this->gender_restriction === strtolower($client->gender);
    }

    /**
     * Get all the clients who attended this class.
     */
    public function getAttendees()
    {
        return Client::whereHas('attendanceRecords', function ($query) {
            $query->where('class_instance_id', $this->id);
        })->get();
    }

    /**
     * Get the count of clients who attended this class.
     */
    public function getAttendeeCount(): int
    {
        return $this->attendanceRecords()->count();
    }

    /**
     * Check if this client has already been marked as attending this class.
     */
    public function hasClientAttended(Client $client): bool
    {
        return $this->attendanceRecords()
            ->where('client_id', $client->id)
            ->exists();
    }

    /**
     * Get the formatted time range for this class instance.
     */
    public function getFormattedTimeRange(string $format = 'g:i A'): string
    {
        return $this->start_time->format($format) . ' - ' . $this->end_time->format($format);
    }

    /**
     * Get a formatted date for this class instance.
     */
    public function getFormattedDate(string $format = 'l, F j, Y'): string
    {
        return $this->start_time->format($format);
    }
}
