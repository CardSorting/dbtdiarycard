<?php

namespace App\Infrastructure\Services;

use App\Domain\Entities\User;
use App\Domain\Enums\Permission;
use App\Domain\Enums\UserRole;
use App\Domain\Services\Interfaces\PermissionServiceInterface;

class PermissionService implements PermissionServiceInterface
{
    /**
     * Check if a user has the specified permission.
     */
    public function hasPermission(User $user, Permission $permission): bool
    {
        $userPermissions = $this->getUserPermissions($user);
        return in_array($permission, $userPermissions);
    }
    
    /**
     * Check if a user has any of the specified permissions.
     */
    public function hasAnyPermission(User $user, array $permissions): bool
    {
        $userPermissions = $this->getUserPermissions($user);
        
        foreach ($permissions as $permission) {
            if (in_array($permission, $userPermissions)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Check if a user has all of the specified permissions.
     */
    public function hasAllPermissions(User $user, array $permissions): bool
    {
        $userPermissions = $this->getUserPermissions($user);
        
        foreach ($permissions as $permission) {
            if (!in_array($permission, $userPermissions)) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Get all permissions for a user.
     */
    public function getUserPermissions(User $user): array
    {
        if (!$user->role) {
            return [];
        }
        
        return $this->getDefaultPermissionsForRole($user->role->value);
    }
    
    /**
     * Get the default permissions for a user role.
     */
    public function getDefaultPermissionsForRole(string $role): array
    {
        return match ($role) {
            UserRole::Admin->value => $this->getAdminPermissions(),
            UserRole::Enterprise->value => $this->getEnterprisePermissions(),
            UserRole::OrganizationAdmin->value => $this->getOrganizationAdminPermissions(),
            UserRole::Therapist->value => $this->getTherapistPermissions(),
            UserRole::CaseManager->value => $this->getCaseManagerPermissions(),
            UserRole::PeerMentor->value => $this->getPeerMentorPermissions(),
            UserRole::PeerSupervisor->value => $this->getPeerSupervisorPermissions(),
            UserRole::Client->value => $this->getClientPermissions(),
            default => [],
        };
    }
    
    /**
     * Get the permissions for the Admin role.
     */
    private function getAdminPermissions(): array
    {
        return [
            Permission::ManageSystem,
            Permission::ViewSystemStats,
            Permission::ManageOrganizations,
            Permission::ViewOrganizations,
            Permission::ManageOrganization,
            Permission::ViewOrganization,
            Permission::ManageUsers,
            Permission::ViewUsers,
            Permission::ManageTherapists,
            Permission::ViewTherapists,
            Permission::ManageClients,
            Permission::ViewClients,
            Permission::ViewClient,
            Permission::ManageDiaryCards,
            Permission::ViewDiaryCards,
            Permission::ManageOwnDiaryCard,
            Permission::ViewOwnDiaryCard,
            Permission::ManageClinicalData,
            Permission::ViewClinicalData,
            Permission::GenerateReports,
            Permission::ViewReports,
            Permission::ManageAttendance,
            Permission::ViewAttendance,
            Permission::ManageBehavioralNotes,
            Permission::ViewBehavioralNotes,
            Permission::ManageTests,
            Permission::ViewTests,
            Permission::ViewAnalytics,
        ];
    }
    
    /**
     * Get the permissions for the Enterprise role.
     */
    private function getEnterprisePermissions(): array
    {
        return [
            Permission::ViewSystemStats,
            Permission::ViewOrganizations,
            Permission::ViewOrganization,
            Permission::ViewUsers,
            Permission::ViewTherapists,
            Permission::ViewClients,
            Permission::ViewClinicalData,
            Permission::GenerateReports,
            Permission::ViewReports,
            Permission::ViewAttendance,
            Permission::ViewBehavioralNotes,
            Permission::ViewTests,
            Permission::ViewAnalytics,
        ];
    }
    
    /**
     * Get the permissions for the OrganizationAdmin role.
     */
    private function getOrganizationAdminPermissions(): array
    {
        return [
            Permission::ManageOrganization,
            Permission::ViewOrganization,
            Permission::ManageUsers,
            Permission::ViewUsers,
            Permission::ManageTherapists,
            Permission::ViewTherapists,
            Permission::ManageClients,
            Permission::ViewClients,
            Permission::ViewClient,
            Permission::ViewDiaryCards,
            Permission::ViewClinicalData,
            Permission::GenerateReports,
            Permission::ViewReports,
            Permission::ManageAttendance,
            Permission::ViewAttendance,
            Permission::ManageBehavioralNotes,
            Permission::ViewBehavioralNotes,
            Permission::ManageTests,
            Permission::ViewTests,
            Permission::ViewAnalytics,
        ];
    }
    
    /**
     * Get the permissions for the Therapist role.
     */
    private function getTherapistPermissions(): array
    {
        return [
            Permission::ViewClients,
            Permission::ViewClient,
            Permission::ManageDiaryCards,
            Permission::ViewDiaryCards,
            Permission::ManageClinicalData,
            Permission::ViewClinicalData,
            Permission::GenerateReports,
            Permission::ViewReports,
            Permission::ManageAttendance,
            Permission::ViewAttendance,
            Permission::ManageBehavioralNotes,
            Permission::ViewBehavioralNotes,
            Permission::ManageTests,
            Permission::ViewTests,
            Permission::ViewAnalytics,
        ];
    }
    
    /**
     * Get the permissions for the CaseManager role.
     */
    private function getCaseManagerPermissions(): array
    {
        return [
            Permission::ViewClients,
            Permission::ViewClient,
            Permission::ViewClinicalData,
            Permission::GenerateReports,
            Permission::ViewReports,
            Permission::ManageAttendance,
            Permission::ViewAttendance,
            Permission::ManageBehavioralNotes,
            Permission::ViewBehavioralNotes,
            Permission::ManageTests,
            Permission::ViewTests,
            Permission::ViewAnalytics,
        ];
    }
    
    /**
     * Get the permissions for the PeerMentor role.
     */
    private function getPeerMentorPermissions(): array
    {
        return [
            Permission::ViewClients,
            Permission::ViewClient,
            // Permission::ViewDiaryCards, // Removed diary card access
            Permission::ViewClinicalData,
            Permission::ManageAttendance,
            Permission::ViewAttendance,
            Permission::ManageBehavioralNotes,
            Permission::ViewBehavioralNotes,
        ];
    }
    
    /**
     * Get the permissions for the PeerSupervisor role.
     */
    private function getPeerSupervisorPermissions(): array
    {
        return [
            // Base permissions (same as PeerMentor)
            Permission::ViewClients,
            Permission::ViewClient,
            Permission::ViewClinicalData,
            Permission::ManageAttendance,
            Permission::ViewAttendance,
            Permission::ManageBehavioralNotes,
            Permission::ViewBehavioralNotes,
            
            // Coordination permissions
            Permission::ManagePeerMentors,
            Permission::ManageMentorSchedules,
        ];
    }
    
    /**
     * Get the permissions for the Client role.
     */
    private function getClientPermissions(): array
    {
        return [
            Permission::ManageOwnDiaryCard,
            Permission::ViewOwnDiaryCard,
        ];
    }
}
