<?php

namespace App\Domain\Entities;

use App\Domain\Enums\ActivityType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceRecord extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'recorded_by_id',
        'class_instance_id',
        'start_time',
        'end_time',
        'activity_type',
        'location',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'activity_type' => ActivityType::class,
    ];

    /**
     * Get the client for this attendance record.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the peer mentor who recorded this attendance.
     */
    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(PeerMentor::class, 'recorded_by_id');
    }
    
    /**
     * Get the class instance this attendance record is for.
     */
    public function classInstance(): BelongsTo
    {
        return $this->belongsTo(ClassInstance::class);
    }

    /**
     * Calculate duration in minutes.
     */
    public function getDurationInMinutesAttribute(): ?int
    {
        if (!$this->end_time) {
            return null;
        }

        return $this->start_time->diffInMinutes($this->end_time);
    }

    /**
     * Is this attendance record for an isolation activity?
     */
    public function isIsolation(): bool
    {
        return $this->activity_type === ActivityType::Isolation;
    }

    /**
     * Is this attendance record for a class?
     */
    public function isClass(): bool
    {
        return $this->activity_type === ActivityType::ClassSession;
    }

    /**
     * Is this attendance record ongoing (no end time yet)?
     */
    public function isOngoing(): bool
    {
        return $this->end_time === null;
    }

    /**
     * End the attendance record now.
     */
    public function endNow(): self
    {
        $this->end_time = now();
        $this->save();
        
        return $this;
    }
}
