<?php

namespace App\Domain\Entities;

use App\Domain\Enums\BehaviorType;
use App\Domain\Enums\DayOfWeek;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BehaviorEntry extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'diary_card_id',
        'behavior_type',
        'day_of_week',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'behavior_type' => BehaviorType::class,
        'day_of_week' => DayOfWeek::class,
    ];

    /**
     * Get the diary card that owns the behavior entry.
     */
    public function diaryCard(): BelongsTo
    {
        return $this->belongsTo(DiaryCard::class);
    }

    /**
     * Check if this behavior entry is of the "Apparently Unimportant" type.
     */
    public function isApparentlyUnimportant(): bool
    {
        return $this->behavior_type === BehaviorType::ApparentlyUnimportant;
    }

    /**
     * Check if this behavior entry is of the "Quality of Life Interfering" type.
     */
    public function isQualityOfLifeInterfering(): bool
    {
        return $this->behavior_type === BehaviorType::QualityOfLifeInterfering;
    }
}
