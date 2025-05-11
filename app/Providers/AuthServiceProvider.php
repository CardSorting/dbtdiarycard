<?php

namespace App\Providers;

use App\Domain\Entities\Client;
use App\Domain\Entities\DiaryCard;
use App\Domain\Entities\Organization;
use App\Domain\Entities\User;
use App\Domain\Enums\Permission;
use App\Domain\Services\Interfaces\PermissionServiceInterface;
use App\Infrastructure\Services\PermissionService;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // Define your model-policy mappings here
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Register the permission service
        $this->app->singleton(PermissionServiceInterface::class, PermissionService::class);

        // Define permission gates
        $this->registerPermissionGates();
        
        // Define resource-based gates
        $this->registerResourceGates();
    }
    
    /**
     * Register all permission-based gates.
     */
    private function registerPermissionGates(): void
    {
        // Register a gate for each permission
        foreach (Permission::cases() as $permission) {
            Gate::define($permission->value, function (User $user) use ($permission) {
                return app(PermissionServiceInterface::class)->hasPermission($user, $permission);
            });
        }
    }
    
    /**
     * Register resource-based gates.
     */
    private function registerResourceGates(): void
    {
        // Organization access
        Gate::define('view-organization', function (User $user, Organization $organization) {
            // Admin and Enterprise can view any organization
            if ($user->isAdmin() || $user->role->value === 'enterprise') {
                return true;
            }
            
            // Organization admin can view their own organization
            if ($user->role->value === 'organization_admin') {
                return $user->organizationAdmin && $user->organizationAdmin->organization_id === $organization->id;
            }
            
            // Therapists can view their own organization
            if ($user->isTherapist()) {
                return $user->therapist && $user->therapist->organization_id === $organization->id;
            }
            
            return false;
        });
        
        // Client access
        Gate::define('view-client', function (User $user, Client $client) {
            // Admin can view any client
            if ($user->isAdmin() || $user->role->value === 'enterprise') {
                return true;
            }
            
            // Organization admin can view clients in their organization
            if ($user->role->value === 'organization_admin') {
                return $user->organizationAdmin && 
                    $client->therapist && 
                    $client->therapist->organization_id === $user->organizationAdmin->organization_id;
            }
            
            // Therapists can view their own clients
            if ($user->isTherapist()) {
                return $user->therapist && $client->therapist_id === $user->therapist->id;
            }
            
            // Peer mentors can view clients they're assigned to
            if ($user->role->value === 'peer_mentor') {
                return $user->peerMentor && $user->peerMentor->clients()->where('id', $client->id)->exists();
            }
            
            // Peer supervisors can view clients in their organization
            if ($user->role->value === 'peer_supervisor') {
                return $user->peerSupervisor && 
                    $client->therapist && 
                    $client->therapist->organization_id === $user->peerSupervisor->organization_id;
            }
            
            // Clients can only view themselves
            if ($user->isClient()) {
                return $user->client && $user->client->id === $client->id;
            }
            
            return false;
        });
        
        // Diary card access
        Gate::define('view-diary-card', function (User $user, DiaryCard $diaryCard) {
            // Admin can view any diary card
            if ($user->isAdmin()) {
                return true;
            }
            
            // Client can view their own diary card
            if ($user->isClient()) {
                return $user->client && $diaryCard->client_id === $user->client->id;
            }
            
            // Therapist can view diary cards of their clients
            if ($user->isTherapist()) {
                return $user->therapist && 
                    $diaryCard->client && 
                    $diaryCard->client->therapist_id === $user->therapist->id;
            }
            
            // Organization admin can view diary cards of clients in their organization
            if ($user->role->value === 'organization_admin') {
                return $user->organizationAdmin && 
                    $diaryCard->client && 
                    $diaryCard->client->therapist && 
                    $diaryCard->client->therapist->organization_id === $user->organizationAdmin->organization_id;
            }
            
            // Enterprise can view all diary cards
            if ($user->role->value === 'enterprise') {
                return true;
            }
            
            // Peer mentor can view diary cards of clients they're assigned to
            if ($user->role->value === 'peer_mentor') {
                return $user->peerMentor && 
                    $diaryCard->client && 
                    $user->peerMentor->clients()->where('id', $diaryCard->client_id)->exists();
            }
            
            return false;
        });
        
        // Peer mentor management gates
        Gate::define('manage_peer_mentors', function (User $user, Organization $organization) {
            // Admins can manage peer mentors in any organization
            if ($user->isAdmin()) {
                return true;
            }
            
            // Organization admins can manage peer mentors in their organization
            if ($user->role->value === 'organization_admin') {
                return $user->organizationAdmin && 
                    $user->organizationAdmin->organization_id === $organization->id;
            }
            
            // Peer supervisors can manage peer mentors in their organization
            if ($user->role->value === 'peer_supervisor') {
                return $user->peerSupervisor && 
                    $user->peerSupervisor->organization_id === $organization->id;
            }
            
            return false;
        });
        
        Gate::define('manage_mentor_schedules', function (User $user, Organization $organization) {
            // Admins can manage mentor schedules in any organization
            if ($user->isAdmin()) {
                return true;
            }
            
            // Organization admins can manage mentor schedules in their organization
            if ($user->role->value === 'organization_admin') {
                return $user->organizationAdmin && 
                    $user->organizationAdmin->organization_id === $organization->id;
            }
            
            // Peer supervisors can manage mentor schedules in their organization
            if ($user->role->value === 'peer_supervisor') {
                return $user->peerSupervisor && 
                    $user->peerSupervisor->organization_id === $organization->id;
            }
            
            return false;
        });
    }
}
