<?php

namespace App\Domain\Entities;

use App\Domain\Enums\IncidentSeverity;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncidentReport extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'reported_by_id',
        'incident_date',
        'location',
        'severity',
        'description',
        'action_taken',
        'follow_up_required',
        'is_resolved',
        'resolved_by_id',
        'resolved_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'incident_date' => 'datetime',
        'resolved_at' => 'datetime',
        'is_resolved' => 'boolean',
        'severity' => IncidentSeverity::class,
    ];

    /**
     * Get the client associated with this incident report.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the peer mentor who reported this incident.
     */
    public function reportedBy(): BelongsTo
    {
        return $this->belongsTo(PeerMentor::class, 'reported_by_id');
    }

    /**
     * Get the user who resolved this incident.
     */
    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by_id');
    }

    /**
     * Check if this incident is critical.
     */
    public function isCritical(): bool
    {
        return $this->severity === IncidentSeverity::Critical;
    }

    /**
     * Check if this incident requires immediate attention.
     */
    public function requiresImmediateAttention(): bool
    {
        return in_array($this->severity, [IncidentSeverity::High, IncidentSeverity::Critical])
            && !$this->is_resolved;
    }

    /**
     * Mark this incident as resolved.
     *
     * @param int|bigint $resolvedById
     * @return self
     */
    public function resolve(int $resolvedById): self
    {
        $this->is_resolved = true;
        $this->resolved_by_id = $resolvedById;
        $this->resolved_at = now();
        $this->save();
        
        return $this;
    }
}
