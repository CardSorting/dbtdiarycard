<?php

namespace App\Domain\Entities;

use App\Domain\Enums\SkillCategory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkillUseRating extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'diary_card_id',
        'skill_category',
        'skill_name',
        'rating',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'skill_category' => SkillCategory::class,
        'rating' => 'integer',
    ];

    /**
     * Get the diary card that owns the skill use rating.
     */
    public function diaryCard(): BelongsTo
    {
        return $this->belongsTo(DiaryCard::class);
    }

    /**
     * Check if the skill was thought about but not used (1-2).
     */
    public function wasThoughtAbout(): bool
    {
        return $this->rating >= 1 && $this->rating <= 2;
    }

    /**
     * Check if the skill was tried but couldn't be used or didn't help (3-4).
     */
    public function wasTried(): bool
    {
        return $this->rating >= 3 && $this->rating <= 4;
    }

    /**
     * Check if the skill was used and helped (5-7).
     */
    public function wasUsedSuccessfully(): bool
    {
        return $this->rating >= 5 && $this->rating <= 7;
    }

    /**
     * Check if the skill helped (ratings 5 or 7).
     */
    public function didHelp(): bool
    {
        return $this->rating === 5 || $this->rating === 7;
    }

    /**
     * Check if the skill was not even thought about.
     */
    public function wasNotThoughtAbout(): bool
    {
        return $this->rating === 0;
    }
}
