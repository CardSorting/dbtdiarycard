<?php

namespace App\Domain\Entities;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BreathalyzerTest extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'conducted_by_id',
        'test_date',
        'bac_level',
        'device_used',
        'device_calibration_date',
        'refused',
        'notes',
        'verified_by_id',
        'verified_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'test_date' => 'datetime',
        'verified_at' => 'datetime',
        'refused' => 'boolean',
        'bac_level' => 'decimal:3',
    ];

    /**
     * Get the client associated with this breathalyzer test.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the peer mentor who conducted this test.
     */
    public function conductedBy(): BelongsTo
    {
        return $this->belongsTo(PeerMentor::class, 'conducted_by_id');
    }

    /**
     * Get the user who verified this test.
     */
    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by_id');
    }

    /**
     * Check if this test has been verified.
     */
    public function isVerified(): bool
    {
        return $this->verified_at !== null;
    }

    /**
     * Check if BAC level is over the legal limit (0.08).
     */
    public function isOverLegalLimit(): bool
    {
        return $this->bac_level !== null && $this->bac_level >= 0.08;
    }

    /**
     * Check if BAC level is over zero (any alcohol detected).
     */
    public function hasAlcoholDetected(): bool
    {
        return $this->bac_level !== null && $this->bac_level > 0;
    }

    /**
     * Get BAC level as formatted string (e.g., "0.045").
     */
    public function getFormattedBacLevelAttribute(): string
    {
        if ($this->bac_level === null) {
            return 'N/A';
        }
        
        return number_format((float)$this->bac_level, 3);
    }

    /**
     * Verify this breathalyzer test.
     *
     * @param int|bigint $verifiedById
     * @return self
     */
    public function verify(int $verifiedById): self
    {
        $this->verified_by_id = $verifiedById;
        $this->verified_at = now();
        $this->save();
        
        return $this;
    }
}
