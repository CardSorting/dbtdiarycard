<?php

namespace App\Domain\Entities;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasUuids;

/**
 * The attributes that are mass assignable.
 *
 * @var array<int, string>
 */
protected $fillable = [
    'user_id',
    'therapist_id',
    'case_manager_id',
    'gender',
    'stage',
    'status',
    'is_residential',
    'start_date',
    'end_date',
];

/**
 * The attributes that should be cast.
 *
 * @var array<string, string>
 */
protected $casts = [
    'is_residential' => 'boolean',
    'start_date' => 'date',
    'end_date' => 'date',
];

    /**
     * Get the user that owns the client profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the therapist that manages the client.
     */
    public function therapist(): BelongsTo
    {
        return $this->belongsTo(Therapist::class);
    }
    
    /**
     * Get the case manager that oversees the client.
     */
    public function caseManager(): BelongsTo
    {
        return $this->belongsTo(CaseManager::class);
    }

    /**
     * Get the diary cards associated with the client.
     */
    public function diaryCards(): HasMany
    {
        return $this->hasMany(DiaryCard::class);
    }

    /**
     * Create a new diary card for this client.
     */
    public function createDiaryCard(array $attributes): DiaryCard
    {
        return $this->diaryCards()->create($attributes);
    }

/**
 * Get the most recent diary card for this client.
 */
public function getLatestDiaryCard(): ?DiaryCard
{
    return $this->diaryCards()->latest('week_start_date')->first();
}

/**
 * Get the attendance records for this client.
 */
public function attendanceRecords()
{
    return $this->hasMany(AttendanceRecord::class);
}

/**
 * Check if this client is residential.
 */
public function isResidential(): bool
{
    return $this->is_residential;
}

/**
 * Check if this client can attend a class based on gender restrictions.
 */
public function canAttendClass(ClassInstance $classInstance): bool
{
    // If not residential, can't attend
    if (!$this->isResidential()) {
        return false;
    }
    
    return $classInstance->canAttend($this);
}
}
