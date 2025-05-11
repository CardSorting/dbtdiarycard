<?php

namespace App\Domain\Entities;

use App\Domain\Enums\RiskTriggerSource;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskAlert extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'risk_assessment_id',
        'trigger_source',
        'trigger_details',
        'acknowledged_by_id',
        'acknowledged_at',
        'escalated',
        'resolution_notes',
        'resolved_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'trigger_source' => RiskTriggerSource::class,
        'trigger_details' => 'array',
        'acknowledged_at' => 'datetime',
        'escalated' => 'boolean',
        'resolved_at' => 'datetime',
    ];

    /**
     * Get the risk assessment that owns this alert.
     */
    public function riskAssessment(): BelongsTo
    {
        return $this->belongsTo(RiskAssessment::class);
    }

    /**
     * Get the user who acknowledged this alert.
     */
    public function acknowledgedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acknowledged_by_id');
    }

    /**
     * Acknowledge this alert.
     */
    public function acknowledge(User $user, ?string $notes = null): void
    {
        $this->acknowledged_by_id = $user->id;
        $this->acknowledged_at = now();
        
        if ($notes) {
            $this->resolution_notes = $notes;
        }
        
        $this->save();
    }

    /**
     * Escalate this alert.
     */
    public function escalate(): void
    {
        $this->escalated = true;
        $this->save();
    }

    /**
     * Resolve this alert.
     */
    public function resolve(string $resolutionNotes): void
    {
        $this->resolution_notes = $resolutionNotes;
        $this->resolved_at = now();
        $this->save();
    }

    /**
     * Check if this alert is pending acknowledgment.
     */
    public function isPending(): bool
    {
        return $this->acknowledged_at === null;
    }

    /**
     * Check if this alert is escalated but not resolved.
     */
    public function isEscalatedAndUnresolved(): bool
    {
        return $this->escalated && $this->resolved_at === null;
    }

    /**
     * Check if this alert has been resolved.
     */
    public function isResolved(): bool
    {
        return $this->resolved_at !== null;
    }

    /**
     * Get the client associated with this alert.
     */
    public function getClient()
    {
        return $this->riskAssessment->client;
    }

    /**
     * Get a summary of this alert.
     */
    public function getSummary(): string
    {
        $client = $this->getClient();
        $assessment = $this->riskAssessment;
        
        return "Alert for {$client->name}: {$assessment->risk_type->label()} - {$assessment->risk_level->label()} triggered by {$this->trigger_source->label()}";
    }
}
