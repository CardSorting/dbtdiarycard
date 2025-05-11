<?php

namespace App\Domain\Entities;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Domain\Entities\Client;

class PeerMentor extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'organization_id',
        'supervisor_id',
        'certification',
        'hire_date',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'hire_date' => 'date',
    ];

    /**
     * Get the user that owns the peer mentor profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the organization that the peer mentor belongs to.
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
    
    /**
     * Get the peer supervisor that manages this peer mentor.
     */
    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(PeerSupervisor::class, 'supervisor_id');
    }

    /**
     * Get the attendance records created by this peer mentor.
     */
    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class, 'recorded_by_id');
    }

    /**
     * Get the incident reports created by this peer mentor.
     */
    public function incidentReports(): HasMany
    {
        return $this->hasMany(IncidentReport::class, 'reported_by_id');
    }

    /**
     * Get the behavioral notes created by this peer mentor.
     */
    public function behavioralNotes(): HasMany
    {
        return $this->hasMany(BehavioralNote::class, 'created_by_id');
    }

    /**
     * Get the UA tests conducted by this peer mentor.
     */
    public function uaTests(): HasMany
    {
        return $this->hasMany(UaTest::class, 'conducted_by_id');
    }

    /**
     * Get the breathalyzer tests conducted by this peer mentor.
     */
    public function breathalyzerTests(): HasMany
    {
        return $this->hasMany(BreathalyzerTest::class, 'conducted_by_id');
    }

    /**
     * Get the admission records created by this peer mentor.
     */
    public function admissionInventories(): HasMany
    {
        return $this->hasMany(AdmissionInventory::class, 'created_by_id');
    }
    
    /**
     * Get the clients associated with this peer mentor through their organization.
     */
    public function clients()
    {
        // Get clients that belong to the same organization as the peer mentor
        return Client::whereHas('therapist', function($query) {
            $query->where('organization_id', $this->organization_id);
        });
    }
}
