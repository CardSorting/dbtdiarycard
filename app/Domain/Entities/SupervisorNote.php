<?php

namespace App\Domain\Entities;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupervisorNote extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'supervisor_id',
        'recipient_id',
        'content',
        'priority',
        'read_at',
        'requires_acknowledgment',
        'acknowledged_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'read_at' => 'datetime',
        'acknowledged_at' => 'datetime',
        'requires_acknowledgment' => 'boolean'
    ];

    /**
     * Get the peer supervisor that created this note.
     */
    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(PeerSupervisor::class, 'supervisor_id');
    }

    /**
     * Get the peer mentor recipient of this note.
     * If recipient_id is null, the note was sent to all mentors.
     */
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(PeerMentor::class, 'recipient_id');
    }

    /**
     * Mark this note as read.
     */
    public function markAsRead(): self
    {
        if (!$this->read_at) {
            $this->read_at = now();
            $this->save();
        }
        
        return $this;
    }

    /**
     * Mark this note as acknowledged.
     */
    public function acknowledge(): self
    {
        if ($this->requires_acknowledgment && !$this->acknowledged_at) {
            $this->acknowledged_at = now();
            $this->save();
        }
        
        return $this;
    }

    /**
     * Check if this note has been read.
     */
    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    /**
     * Check if this note has been acknowledged.
     */
    public function isAcknowledged(): bool
    {
        return $this->acknowledged_at !== null;
    }

    /**
     * Check if this note is addressed to all mentors.
     */
    public function isBroadcast(): bool
    {
        return $this->recipient_id === null;
    }

    /**
     * Get notes for a specific peer mentor.
     * Includes both direct notes and broadcast notes.
     */
    public static function forMentor(PeerMentor $mentor)
    {
        return self::where(function($query) use ($mentor) {
            $query->where('recipient_id', $mentor->id)
                  ->orWhereNull('recipient_id');
        })
        ->whereHas('supervisor', function($query) use ($mentor) {
            // Only include broadcast notes from supervisors in the same organization
            $query->where('organization_id', $mentor->organization_id);
        });
    }
}
