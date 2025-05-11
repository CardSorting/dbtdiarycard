<?php

namespace App\Domain\Entities;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UaTest extends Model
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
        'test_type',
        'substances_tested',
        'positive_results',
        'refused',
        'sample_temperature',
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
        'substances_tested' => 'array',
        'positive_results' => 'array',
    ];

    /**
     * Get the client associated with this UA test.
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
     * Check if any substances tested positive.
     */
    public function hasPositiveResults(): bool
    {
        return !empty($this->positive_results);
    }

    /**
     * Get count of positive results.
     */
    public function positiveResultsCount(): int
    {
        return count($this->positive_results ?? []);
    }

    /**
     * Verify this UA test.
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
