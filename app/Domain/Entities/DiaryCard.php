<?php

namespace App\Domain\Entities;

use App\Domain\Enums\DayOfWeek;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DiaryCard extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'week_start_date',
        'filled_out_frequency',
        'filled_out_in_session',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'week_start_date' => 'date',
        'filled_out_in_session' => 'boolean',
    ];

    /**
     * Get the client that owns the diary card.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the daily entries for this diary card.
     */
    public function dailyEntries(): HasMany
    {
        return $this->hasMany(DailyEntry::class);
    }

    /**
     * Get the behavior entries for this diary card.
     */
    public function behaviorEntries(): HasMany
    {
        return $this->hasMany(BehaviorEntry::class);
    }

    /**
     * Get the skill use ratings for this diary card.
     */
    public function skillUseRatings(): HasMany
    {
        return $this->hasMany(SkillUseRating::class);
    }

    /**
     * Get the weekly summary for this diary card.
     */
    public function weeklySummary(): HasOne
    {
        return $this->hasOne(WeeklySummary::class);
    }

    /**
     * Create a daily entry for a specific day of the week.
     */
    public function createDailyEntry(DayOfWeek $dayOfWeek, array $attributes = []): DailyEntry
    {
        return $this->dailyEntries()->create(array_merge([
            'day_of_week' => $dayOfWeek->value,
        ], $attributes));
    }

    /**
     * Get the daily entry for a specific day of the week.
     */
    public function getDailyEntry(DayOfWeek $dayOfWeek): ?DailyEntry
    {
        return $this->dailyEntries()->where('day_of_week', $dayOfWeek->value)->first();
    }

    /**
     * Create or update the weekly summary for this diary card.
     */
    public function createOrUpdateWeeklySummary(array $attributes): WeeklySummary
    {
        if ($this->weeklySummary) {
            $this->weeklySummary->update($attributes);
            return $this->weeklySummary;
        }

        return $this->weeklySummary()->create($attributes);
    }
}
