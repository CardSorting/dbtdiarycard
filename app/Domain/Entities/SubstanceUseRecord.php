<?php

namespace App\Domain\Entities;

use App\Domain\Enums\SubstanceType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubstanceUseRecord extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'daily_entry_id',
        'substance_type',
        'details',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'substance_type' => SubstanceType::class,
    ];

    /**
     * Get the daily entry that owns the substance use record.
     */
    public function dailyEntry(): BelongsTo
    {
        return $this->belongsTo(DailyEntry::class);
    }

    /**
     * Check if this substance use record is for street drugs.
     */
    public function isStreetDrugs(): bool
    {
        return $this->substance_type === SubstanceType::StreetDrugs;
    }

    /**
     * Check if this substance use record is for alcohol.
     */
    public function isAlcohol(): bool
    {
        return $this->substance_type === SubstanceType::Alcohol;
    }

    /**
     * Check if this substance use record is for prescription medications.
     */
    public function isPrescription(): bool
    {
        return $this->substance_type === SubstanceType::Prescriptions;
    }

    /**
     * Check if this substance use record is for over-the-counter medications.
     */
    public function isOverTheCounter(): bool
    {
        return $this->substance_type === SubstanceType::OverTheCounter;
    }
}
