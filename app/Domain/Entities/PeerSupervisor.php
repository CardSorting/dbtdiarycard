<?php

namespace App\Domain\Entities;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeerSupervisor extends Model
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
        'certification',
        'hire_date',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'hire_date' => 'date',
    ];

    /**
     * Get the user that owns the peer supervisor profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the organization that the peer supervisor belongs to.
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Get the peer mentors managed by this supervisor.
     */
    public function managedPeerMentors(): HasMany
    {
        return $this->hasMany(PeerMentor::class, 'supervisor_id');
    }

    /**
     * Get the supervisor notes created by this peer supervisor.
     */
    public function supervisorNotes(): HasMany
    {
        return $this->hasMany(SupervisorNote::class, 'supervisor_id');
    }

    /**
     * Get the clients associated with this peer supervisor's organization.
     */
    public function clients()
    {
        // Get clients that belong to the same organization as the peer supervisor
        return Client::whereHas('therapist', function($query) {
            $query->where('organization_id', $this->organization_id);
        });
    }

    /**
     * Send a note to a specific peer mentor.
     *
     * @param PeerMentor $mentor The peer mentor to send the note to
     * @param string $content The content of the note
     * @param string $priority The priority of the note (low, medium, high)
     * @param bool $requiresAcknowledgment Whether the note requires acknowledgment
     * @return SupervisorNote
     */
    public function sendNoteToMentor(
        PeerMentor $mentor, 
        string $content, 
        string $priority = 'medium',
        bool $requiresAcknowledgment = false
    ): SupervisorNote {
        return SupervisorNote::create([
            'supervisor_id' => $this->id,
            'recipient_id' => $mentor->id,
            'content' => $content,
            'priority' => $priority,
            'requires_acknowledgment' => $requiresAcknowledgment,
        ]);
    }

    /**
     * Send a note to all peer mentors managed by this supervisor.
     *
     * @param string $content The content of the note
     * @param string $priority The priority of the note (low, medium, high)
     * @param bool $requiresAcknowledgment Whether the note requires acknowledgment
     * @return SupervisorNote
     */
    public function sendNoteToAllMentors(
        string $content, 
        string $priority = 'medium',
        bool $requiresAcknowledgment = false
    ): SupervisorNote {
        return SupervisorNote::create([
            'supervisor_id' => $this->id,
            'recipient_id' => null, // null means sent to all mentors
            'content' => $content,
            'priority' => $priority,
            'requires_acknowledgment' => $requiresAcknowledgment,
        ]);
    }
}
