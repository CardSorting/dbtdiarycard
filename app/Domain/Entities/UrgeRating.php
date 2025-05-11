<?php

namespace App\Domain\Entities;

use App\Domain\Enums\UrgeType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UrgeRating extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'daily_entry_id',
        'urge_type',
        'rating',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'urge_type' => UrgeType::class,
        'rating' => 'integer',
    ];

    /**
     * Get the daily entry that owns the urge rating.
     */
    public function dailyEntry(): BelongsTo
    {
        return $this->belongsTo(DailyEntry::class);
    }

    /**
     * Check if this urge rating has a high value (4-5).
     */
    public function isHigh(): bool
    {
        return $this->rating >= 4;
    }

    /**
     * Check if this urge rating has a moderate value (2-3).
     */
    public function isModerate(): bool
    {
        return $this->rating >= 2 && $this->rating <= 3;
    }

    /**
     * Check if this urge rating has a low value (0-1).
     */
    public function isLow(): bool
    {
        return $this->rating <= 1;
    }

    /**
     * Check if this urge is concerning (3 or higher).
     */
    public function isConcerning(): bool
    {
        return $this->rating >= 3;
    }
}
