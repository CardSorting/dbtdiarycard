<?php

namespace App\Domain\Entities;

use App\Domain\Enums\UserRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'role' => UserRole::class,
    ];

    /**
     * Get the therapist profile associated with the user.
     */
    public function therapist(): HasOne
    {
        return $this->hasOne(Therapist::class);
    }

    /**
     * Get the client profile associated with the user.
     */
    public function client(): HasOne
    {
        return $this->hasOne(Client::class);
    }

    /**
     * Get the case manager profile associated with the user.
     */
    public function caseManager(): HasOne
    {
        return $this->hasOne(CaseManager::class);
    }
    
    /**
     * Get the peer mentor profile associated with the user.
     */
    public function peerMentor(): HasOne
    {
        return $this->hasOne(PeerMentor::class);
    }
    
    /**
     * Get the peer supervisor profile associated with the user.
     */
    public function peerSupervisor(): HasOne
    {
        return $this->hasOne(PeerSupervisor::class);
    }

    /**
     * Check if the user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    /**
     * Check if the user is a therapist.
     */
    public function isTherapist(): bool
    {
        return $this->role === UserRole::Therapist;
    }

    /**
     * Check if the user is a client.
     */
    public function isClient(): bool
    {
        return $this->role === UserRole::Client;
    }

    /**
     * Check if the user is a case manager.
     */
    public function isCaseManager(): bool
    {
        return $this->role === UserRole::CaseManager;
    }
    
    /**
     * Check if the user is a peer mentor.
     */
    public function isPeerMentor(): bool
    {
        return $this->role === UserRole::PeerMentor;
    }
    
    /**
     * Check if the user is a peer supervisor.
     */
    public function isPeerSupervisor(): bool
    {
        return $this->role === UserRole::PeerSupervisor;
    }
}
