<?php

namespace App\Domain\Entities;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'address',
        'contact_email',
        'contact_phone',
        'status',
    ];

    /**
     * Get the organization admins associated with the organization.
     */
    public function organizationAdmins(): HasMany
    {
        return $this->hasMany(OrganizationAdmin::class);
    }

    /**
     * Get the therapists associated with the organization.
     */
    public function therapists(): HasMany
    {
        return $this->hasMany(Therapist::class);
    }

    /**
     * Get all clients associated with the organization's therapists.
     */
    public function clients()
    {
        return Client::whereHas('therapist', function ($query) {
            $query->where('organization_id', $this->id);
        });
    }

    /**
     * Create a new organization admin.
     */
    public function createAdmin(User $user, array $permissions = null): OrganizationAdmin
    {
        return $this->organizationAdmins()->create([
            'user_id' => $user->id,
            'permissions' => $permissions,
        ]);
    }

    /**
     * Check if the organization is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
