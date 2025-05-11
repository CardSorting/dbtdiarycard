<?php

namespace App\Domain\Entities;

use App\Domain\Enums\RiskLevel;
use App\Domain\Enums\RiskType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RiskAssessment extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'diary_card_id',
        'risk_type',
        'risk_level',
        'generated_at',
        'notes',
        'is_active',
        'reviewed_by_id',
        'reviewed_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'risk_type' => RiskType::class,
        'risk_level' => RiskLevel::class,
        'generated_at' => 'datetime',
        'is_active' => 'boolean',
        'reviewed_at' => 'datetime',
    ];

    /**
     * Get the client that owns the risk assessment.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the diary card that triggered this risk assessment, if any.
     */
    public function diaryCard(): BelongsTo
    {
        return $this->belongsTo(DiaryCard::class);
    }

    /**
     * Get the user who reviewed this risk assessment.
     */
    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by_id');
    }

    /**
     * Get the risk alerts associated with this assessment.
     */
    public function riskAlerts(): HasMany
    {
        return $this->hasMany(RiskAlert::class);
    }

    /**
     * Get the risk factors associated with this assessment.
     */
    public function riskFactors(): HasMany
    {
        return $this->hasMany(RiskFactor::class);
    }

    /**
     * Escalate the risk level of this assessment.
     */
    public function escalateRisk(RiskLevel $newLevel, string $reason): void
    {
        $oldLevel = $this->risk_level;
        
        // Only escalate if the new level is higher
        if ($newLevel->severity() > $oldLevel->severity()) {
            $this->risk_level = $newLevel;
            $this->notes = trim($this->notes . "\n\nEscalated from {$oldLevel->label()} to {$newLevel->label()}: $reason");
            $this->save();
            
            // Create an alert for this escalation if it requires immediate attention
            if ($newLevel->requiresImmediateAttention()) {
                $this->riskAlerts()->create([
                    'trigger_source' => 'manual_escalation',
                    'trigger_details' => json_encode([
                        'previous_level' => $oldLevel->value,
                        'new_level' => $newLevel->value,
                        'reason' => $reason,
                    ]),
                    'escalated' => true,
                ]);
            }
        }
    }

    /**
     * Mark this risk assessment as reviewed.
     */
    public function markAsReviewed(User $user): void
    {
        $this->reviewed_by_id = $user->id;
        $this->reviewed_at = now();
        $this->save();
    }

    /**
     * Mark this risk assessment as inactive.
     */
    public function markAsInactive(): void
    {
        $this->is_active = false;
        $this->save();
    }

    /**
     * Check if this risk assessment has been escalated.
     */
    public function isEscalated(): bool
    {
        return $this->riskAlerts()->where('escalated', true)->exists();
    }

    /**
     * Check if this risk assessment requires immediate action.
     */
    public function requiresImmediateAction(): bool
    {
        return $this->risk_level->requiresImmediateAttention();
    }

    /**
     * Check if this risk assessment has been reviewed.
     */
    public function isReviewed(): bool
    {
        return $this->reviewed_at !== null;
    }

    /**
     * Get all pending alerts for this assessment.
     */
    public function getPendingAlerts()
    {
        return $this->riskAlerts()
            ->whereNull('acknowledged_at')
            ->orWhere('escalated', true)
            ->whereNull('resolved_at')
            ->get();
    }

    /**
     * Create a new risk alert for this assessment.
     */
    public function createAlert(string $triggerSource, array $triggerDetails = [], bool $escalated = false): RiskAlert
    {
        return $this->riskAlerts()->create([
            'trigger_source' => $triggerSource,
            'trigger_details' => json_encode($triggerDetails),
            'escalated' => $escalated,
        ]);
    }
}
