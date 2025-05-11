<?php

namespace App\Domain\Entities;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BehavioralNote extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'created_by_id',
        'observation_date',
        'location',
        'behavior_observed',
        'context',
        'intervention',
        'outcome',
        'requires_follow_up',
        'follow_up_notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'observation_date' => 'datetime',
        'requires_follow_up' => 'boolean',
    ];

    /**
     * Get the client associated with this behavioral note.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the peer mentor who created this note.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(PeerMentor::class, 'created_by_id');
    }

    /**
     * Check if this note requires follow-up.
     */
    public function needsFollowUp(): bool
    {
        return $this->requires_follow_up;
    }

    /**
     * Mark this note as requiring follow-up.
     */
    public function markForFollowUp(string $notes = null): self
    {
        $this->requires_follow_up = true;
        
        if ($notes) {
            $this->follow_up_notes = $notes;
        }
        
        $this->save();
        
        return $this;
    }

    /**
     * Clear the follow-up flag.
     */
    public function clearFollowUp(): self
    {
        $this->requires_follow_up = false;
        $this->save();
        
        return $this;
    }
}
