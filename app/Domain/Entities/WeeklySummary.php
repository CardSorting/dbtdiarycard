<?php

namespace App\Domain\Entities;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeeklySummary extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'diary_card_id',
        'achievements',
        'discussion_topics',
    ];

    /**
     * Get the diary card that owns the weekly summary.
     */
    public function diaryCard(): BelongsTo
    {
        return $this->belongsTo(DiaryCard::class);
    }

    /**
     * Get the client through the diary card.
     */
    public function client()
    {
        return $this->diaryCard->client;
    }

    /**
     * Get the therapist through the diary card and client.
     */
    public function therapist()
    {
        return $this->diaryCard->client->therapist;
    }

    /**
     * Check if this summary has any achievements recorded.
     */
    public function hasAchievements(): bool
    {
        return !empty($this->achievements);
    }

    /**
     * Check if this summary has any discussion topics recorded.
     */
    public function hasDiscussionTopics(): bool
    {
        return !empty($this->discussion_topics);
    }
}
