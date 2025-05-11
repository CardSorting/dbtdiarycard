<?php

namespace App\Infrastructure\Services\Dashboard;

use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;
use App\Domain\Repositories\Interfaces\OrganizationRepositoryInterface;
use App\Domain\Repositories\Interfaces\TherapistRepositoryInterface;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;
use App\Domain\Services\Interfaces\PermissionServiceInterface;

class OrganizationAdminDashboardService extends AbstractDashboardService
{
    /**
     * @var OrganizationRepositoryInterface
     */
    private $organizationRepository;
    
    /**
     * @var TherapistRepositoryInterface
     */
    private $therapistRepository;
    
    /**
     * @var ClientRepositoryInterface
     */
    private $clientRepository;
    
    /**
     * OrganizationAdminDashboardService constructor.
     */
    public function __construct(
        PermissionServiceInterface $permissionService,
        OrganizationRepositoryInterface $organizationRepository,
        TherapistRepositoryInterface $therapistRepository,
        ClientRepositoryInterface $clientRepository
    ) {
        parent::__construct($permissionService);
        $this->organizationRepository = $organizationRepository;
        $this->therapistRepository = $therapistRepository;
        $this->clientRepository = $clientRepository;
    }
    
    /**
     * Get dashboard data for an organization admin user.
     */
    public function getDashboardData(User $user): array
    {
        if (!$user->organizationAdmin) {
            return [
                'error' => 'User does not have an organization admin profile',
            ];
        }
        
        $organization = $user->organizationAdmin->organization;
        
        if (!$organization) {
            return [
                'error' => 'Organization admin is not associated with an organization',
            ];
        }
        
        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
            ],
            'organization' => [
                'id' => $organization->id,
                'name' => $organization->name,
                'status' => $organization->status,
                'contactEmail' => $organization->contact_email,
                'contactPhone' => $organization->contact_phone,
            ],
            'therapistStats' => $this->getTherapistStats($organization->id),
            'clientStats' => $this->getClientStats($organization->id),
            'clinicalMetrics' => $this->getClinicalMetrics($organization->id),
            'recentActivity' => $this->getRecentActivity($organization->id),
            'permissions' => $this->permissionService->getUserPermissions($user),
        ];
    }
    
    /**
     * Get the role supported by this dashboard service.
     */
    protected function getSupportedRole(): UserRole
    {
        return UserRole::OrganizationAdmin;
    }
    
    /**
     * Get therapist statistics for the organization.
     */
    private function getTherapistStats(string $organizationId): array
    {
        return [
            'totalTherapists' => $this->therapistRepository->countByOrganization($organizationId),
            'activeTherapists' => $this->therapistRepository->countByOrganizationAndStatus($organizationId, 'active'),
            'therapistsBySpecialization' => $this->therapistRepository->countByOrganizationGroupedBySpecialization($organizationId),
            'recentTherapists' => $this->therapistRepository->findByOrganization($organizationId, ['created_at' => 'DESC'], 5),
        ];
    }
    
    /**
     * Get client statistics for the organization.
     */
    private function getClientStats(string $organizationId): array
    {
        return [
            'totalClients' => $this->clientRepository->countByOrganization($organizationId),
            'activeClients' => $this->clientRepository->countByOrganizationAndStatus($organizationId, 'active'),
            'clientsByStage' => $this->clientRepository->countByOrganizationGroupedByStage($organizationId),
            'recentClients' => $this->clientRepository->findByOrganization($organizationId, ['created_at' => 'DESC'], 5),
        ];
    }
    
    /**
     * Get clinical metrics for the organization.
     */
    private function getClinicalMetrics(string $organizationId): array
    {
        return [
            'diaryCardCompletionRate' => 0.78, // Placeholder for actual calculation
            'therapistClientRatio' => 0,       // Placeholder for actual calculation
            'averageSessionsPerClient' => 0,   // Placeholder for actual calculation
            'clientOutcomeMetrics' => [],      // Placeholder for actual outcome metrics
        ];
    }
    
    /**
     * Get recent activity for the organization.
     */
    private function getRecentActivity(string $organizationId): array
    {
        return [
            'recentTherapistAssignments' => [], // Placeholder for recent therapist assignments
            'recentClientAdmissions' => [],     // Placeholder for recent client admissions
            'recentClinicalEvents' => [],       // Placeholder for recent clinical events
        ];
    }
}
