<?php

namespace App\Domain\Entities;

use App\Domain\Enums\DayOfWeek;
use App\Domain\Enums\EmotionType;
use App\Domain\Enums\UrgeType;
use App\Domain\Enums\ActionType;
use App\Domain\Enums\SubstanceType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DailyEntry extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'diary_card_id',
        'day_of_week',
        'sleep_hours',
        'skills_used',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'day_of_week' => DayOfWeek::class,
        'sleep_hours' => 'float',
        'skills_used' => 'boolean',
    ];

    /**
     * Get the diary card that owns the daily entry.
     */
    public function diaryCard(): BelongsTo
    {
        return $this->belongsTo(DiaryCard::class);
    }

    /**
     * Get the emotion ratings for this daily entry.
     */
    public function emotionRatings(): HasMany
    {
        return $this->hasMany(EmotionRating::class);
    }

    /**
     * Get the urge ratings for this daily entry.
     */
    public function urgeRatings(): HasMany
    {
        return $this->hasMany(UrgeRating::class);
    }

    /**
     * Get the action records for this daily entry.
     */
    public function actionRecords(): HasMany
    {
        return $this->hasMany(ActionRecord::class);
    }

    /**
     * Get the substance use records for this daily entry.
     */
    public function substanceUseRecords(): HasMany
    {
        return $this->hasMany(SubstanceUseRecord::class);
    }

    /**
     * Add or update an emotion rating.
     */
    public function rateEmotion(EmotionType $emotionType, int $rating, ?string $notes = null): EmotionRating
    {
        $emotionRating = $this->emotionRatings()->updateOrCreate(
            ['emotion_type' => $emotionType->value],
            ['rating' => $rating, 'notes' => $notes]
        );

        return $emotionRating;
    }

    /**
     * Add or update an urge rating.
     */
    public function rateUrge(UrgeType $urgeType, int $rating, ?string $notes = null): UrgeRating
    {
        $urgeRating = $this->urgeRatings()->updateOrCreate(
            ['urge_type' => $urgeType->value],
            ['rating' => $rating, 'notes' => $notes]
        );

        return $urgeRating;
    }

    /**
     * Record an action.
     */
    public function recordAction(ActionType $actionType, bool $occurred, ?int $count = null, ?string $notes = null): ActionRecord
    {
        $actionRecord = $this->actionRecords()->updateOrCreate(
            ['action_type' => $actionType->value],
            ['occurred' => $occurred, 'count' => $count, 'notes' => $notes]
        );

        return $actionRecord;
    }

    /**
     * Record substance use.
     */
    public function recordSubstanceUse(SubstanceType $substanceType, ?string $details = null): SubstanceUseRecord
    {
        $substanceUseRecord = $this->substanceUseRecords()->updateOrCreate(
            ['substance_type' => $substanceType->value],
            ['details' => $details]
        );

        return $substanceUseRecord;
    }
}
