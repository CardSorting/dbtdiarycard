<?php

namespace App\Domain\Entities;

use App\Domain\Enums\ActionType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActionRecord extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'daily_entry_id',
        'action_type',
        'occurred',
        'count',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'action_type' => ActionType::class,
        'occurred' => 'boolean',
        'count' => 'integer',
    ];

    /**
     * Get the daily entry that owns the action record.
     */
    public function dailyEntry(): BelongsTo
    {
        return $this->belongsTo(DailyEntry::class);
    }

    /**
     * Check if this action is related to self-harm.
     */
    public function isSelfHarm(): bool
    {
        return $this->action_type === ActionType::SelfHarm;
    }

    /**
     * Check if this action is related to suicide attempt.
     */
    public function isSuicideAttempt(): bool
    {
        return $this->action_type === ActionType::SuicideAttempt;
    }

    /**
     * Check if this is a high-risk action that requires immediate attention.
     */
    public function isHighRisk(): bool
    {
        return $this->occurred && ($this->isSelfHarm() || $this->isSuicideAttempt());
    }
}
