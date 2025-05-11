<?php

namespace App\Infrastructure\Services\Dashboard;

use App\Domain\Entities\User;
use App\Domain\Enums\ClientStageType;
use App\Domain\Enums\UserRole;
use App\Domain\Repositories\Interfaces\DiaryCardRepositoryInterface;
use App\Domain\Repositories\Interfaces\OrganizationRepositoryInterface;
use App\Domain\Repositories\Interfaces\TherapistRepositoryInterface;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;
use App\Domain\Services\Interfaces\PermissionServiceInterface;
use Carbon\Carbon;

class EnterpriseDashboardService extends AbstractDashboardService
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
     * @var DiaryCardRepositoryInterface
     */
    private $diaryCardRepository;
    
    /**
     * EnterpriseDashboardService constructor.
     */
    public function __construct(
        PermissionServiceInterface $permissionService,
        OrganizationRepositoryInterface $organizationRepository,
        TherapistRepositoryInterface $therapistRepository,
        ClientRepositoryInterface $clientRepository,
        DiaryCardRepositoryInterface $diaryCardRepository
    ) {
        parent::__construct($permissionService);
        $this->organizationRepository = $organizationRepository;
        $this->therapistRepository = $therapistRepository;
        $this->clientRepository = $clientRepository;
        $this->diaryCardRepository = $diaryCardRepository;
    }
    
    /**
     * Get dashboard data for an enterprise user.
     */
    public function getDashboardData(User $user): array
    {
        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
            ],
            'organizationStats' => $this->getOrganizationStats(),
            'therapistStats' => $this->getTherapistStats(),
            'clientStats' => $this->getClientStats(),
            'clinicalMetrics' => $this->getClinicalMetrics(),
            'comparativeAnalytics' => $this->getComparativeAnalytics(),
            'permissions' => $this->permissionService->getUserPermissions($user),
        ];
    }
    
    /**
     * Get the role supported by this dashboard service.
     */
    protected function getSupportedRole(): UserRole
    {
        return UserRole::Enterprise;
    }
    
    /**
     * Get organization statistics.
     */
    private function getOrganizationStats(): array
    {
        // Get organization growth by month for the last 12 months
        $organizationGrowth = $this->organizationRepository->getOrganizationGrowthByMonth(12);
        
        // Get organizations grouped by region
        $organizations = $this->organizationRepository->findAll();
        $organizationsByRegion = [];
        
        foreach ($organizations as $organization) {
            $region = $organization->region ?? 'Unknown';
            
            if (!isset($organizationsByRegion[$region])) {
                $organizationsByRegion[$region] = 0;
            }
            
            $organizationsByRegion[$region]++;
        }
        
        // Get top performing organizations by client count with success metrics
        $topPerformingOrganizations = $this->organizationRepository->findTopOrganizationsByClientCount(5);
        
        foreach ($topPerformingOrganizations as &$organization) {
            // Add additional success metrics
            $organization->therapist_count = $this->therapistRepository->countByOrganization($organization->id);
            $organization->client_count = $this->clientRepository->countByOrganization($organization->id);
            $organization->diary_card_completion_rate = $this->diaryCardRepository->getCompletionRateByOrganization($organization->id);
            $organization->average_client_retention = $this->clientRepository->getAverageRetentionByOrganization($organization->id);
        }
        
        return [
            'totalOrganizations' => $this->organizationRepository->count(),
            'activeOrganizations' => $this->organizationRepository->count(['status' => 'active']),
            'inactiveOrganizations' => $this->organizationRepository->count(['status' => 'inactive']),
            'organizationGrowth' => $organizationGrowth,
            'organizationsByRegion' => $organizationsByRegion,
            'topPerformingOrganizations' => $topPerformingOrganizations,
        ];
    }
    
    /**
     * Get therapist statistics.
     */
    private function getTherapistStats(): array
    {
        // Get therapist growth by month for the last 12 months
        $therapistGrowth = $this->therapistRepository->getTherapistGrowthByMonth(12);
        
        // Calculate therapist growth rate
        $previousYearCount = $this->therapistRepository->countCreatedBefore(Carbon::now()->subYear());
        $currentCount = $this->therapistRepository->count();
        $therapistGrowthRate = $previousYearCount > 0 ? 
            round((($currentCount - $previousYearCount) / $previousYearCount) * 100, 2) : 0;
        
        // Get therapists grouped by specialization
        $therapists = $this->therapistRepository->findAll();
        $therapistsBySpecialization = [];
        
        foreach ($therapists as $therapist) {
            $specialization = $therapist->specialization ?? 'General';
            
            if (!isset($therapistsBySpecialization[$specialization])) {
                $therapistsBySpecialization[$specialization] = 0;
            }
            
            $therapistsBySpecialization[$specialization]++;
        }
        
        // Get therapists by organization with counts
        $therapistsByOrganization = $this->therapistRepository->countByOrganizationGrouped();
        
        // Get therapist retention data
        $therapistRetention = $this->therapistRepository->getRetentionRates();
        
        return [
            'totalTherapists' => $currentCount,
            'activeTherapists' => $this->therapistRepository->count(['status' => 'active']),
            'inactiveTherapists' => $this->therapistRepository->count(['status' => 'inactive']),
            'therapistGrowth' => $therapistGrowth,
            'therapistGrowthRate' => $therapistGrowthRate,
            'therapistsBySpecialization' => $therapistsBySpecialization,
            'therapistsByOrganization' => $therapistsByOrganization,
            'therapistRetention' => $therapistRetention,
            'averageClientLoadPerTherapist' => $currentCount > 0 ? 
                round($this->clientRepository->count() / $currentCount, 1) : 0,
        ];
    }
    
    /**
     * Get client statistics.
     */
    private function getClientStats(): array
    {
        // Get client growth by month for the last 12 months
        $clientGrowth = $this->clientRepository->getClientGrowthByMonth(12);
        
        // Calculate client growth rate
        $previousYearCount = $this->clientRepository->countCreatedBefore(Carbon::now()->subYear());
        $currentCount = $this->clientRepository->count();
        $clientGrowthRate = $previousYearCount > 0 ? 
            round((($currentCount - $previousYearCount) / $previousYearCount) * 100, 2) : 0;
        
        // Get clients by stage
        $clientsByStage = $this->clientRepository->countByStage();
        
        // Get clients by organization with counts
        $clientsByOrganization = $this->clientRepository->countByOrganizationGrouped();
        
        // Get client progression through stages
        $stageProgressionData = $this->clientRepository->getStageProgressionRates();
        
        // Get client retention data
        $clientRetention = $this->clientRepository->getRetentionRates();
        
        // Get client exit analysis data
        $clientExitAnalysis = [
            'graduationCount' => $this->clientRepository->countByStage(ClientStageType::Graduation),
            'incidentExitCount' => $this->clientRepository->countByStage(ClientStageType::Incident),
            'amaExitCount' => $this->clientRepository->countByStage(ClientStageType::AMA),
            'dischargedCount' => $this->clientRepository->countByStage(ClientStageType::Discharged),
        ];
        
        // Calculate exit reason percentages
        $totalExits = $clientExitAnalysis['graduationCount'] + 
                     $clientExitAnalysis['incidentExitCount'] + 
                     $clientExitAnalysis['amaExitCount'] + 
                     $clientExitAnalysis['dischargedCount'];
                     
        if ($totalExits > 0) {
            $clientExitAnalysis['graduationRate'] = round(($clientExitAnalysis['graduationCount'] / $totalExits) * 100, 2);
            $clientExitAnalysis['incidentExitRate'] = round(($clientExitAnalysis['incidentExitCount'] / $totalExits) * 100, 2);
            $clientExitAnalysis['amaExitRate'] = round(($clientExitAnalysis['amaExitCount'] / $totalExits) * 100, 2);
            $clientExitAnalysis['dischargedRate'] = round(($clientExitAnalysis['dischargedCount'] / $totalExits) * 100, 2);
        }
        
        // Get trends for each exit reason over time (last 12 months)
        $clientExitAnalysis['exitTrends'] = $this->clientRepository->getExitTrendsByMonth(12);
        
        return [
            'totalClients' => $currentCount,
            'activeClients' => $this->clientRepository->count(['status' => 'active']),
            'inactiveClients' => $this->clientRepository->count(['status' => 'inactive']),
            'clientGrowth' => $clientGrowth,
            'clientGrowthRate' => $clientGrowthRate,
            'clientsByStage' => $clientsByStage,
            'clientsByOrganization' => $clientsByOrganization,
            'stageProgressionData' => $stageProgressionData,
            'clientRetention' => $clientRetention,
            'clientExitAnalysis' => $clientExitAnalysis,
            'averageClientTreatmentDuration' => $this->clientRepository->getAverageTreatmentDuration(),
        ];
    }
    
    /**
     * Get clinical metrics.
     */
    private function getClinicalMetrics(): array
    {
        // Get overall diary card completion rate
        $totalDiaryCards = $this->diaryCardRepository->count();
        $completedDiaryCards = $this->diaryCardRepository->count(['status' => 'completed']);
        $overallDiaryCardCompletionRate = $totalDiaryCards > 0 ? 
            round(($completedDiaryCards / $totalDiaryCards) * 100, 2) : 0;
        
        // Get diary card completion trends over time (last 12 months)
        $diaryCardCompletionTrends = $this->diaryCardRepository->getCompletionTrendsByMonth(12);
        
        // Get clinical outcome metrics
        $clinicalOutcomeMetrics = [
            'emotionImprovement' => $this->clientRepository->getAverageEmotionImprovement(),
            'behaviorReduction' => $this->clientRepository->getAverageBehaviorReduction(),
            'skillUseIncrease' => $this->clientRepository->getAverageSkillUseIncrease(),
            'stageAdvancementRate' => $this->clientRepository->getStageAdvancementRate(),
        ];
        
        // Get treatment effectiveness ratios by therapy type/approach
        $treatmentEffectivenessRatios = $this->clientRepository->getTreatmentEffectivenessByApproach();
        
        // Get effectiveness by client demographics
        $effectivenessByDemographics = $this->clientRepository->getEffectivenessByDemographics();
        
        return [
            'overallDiaryCardCompletionRate' => $overallDiaryCardCompletionRate,
            'diaryCardCompletionTrends' => $diaryCardCompletionTrends,
            'clinicalOutcomeMetrics' => $clinicalOutcomeMetrics,
            'treatmentEffectivenessRatios' => $treatmentEffectivenessRatios,
            'effectivenessByDemographics' => $effectivenessByDemographics,
            'averageImprovementTimeframes' => $this->clientRepository->getAverageImprovementTimeframes(),
        ];
    }
    
    /**
     * Get comparative analytics between organizations.
     */
    private function getComparativeAnalytics(): array
    {
        // Get all active organizations
        $organizations = $this->organizationRepository->findBy(['status' => 'active']);
        
        // Prepare organization performance comparison data
        $organizationPerformanceComparison = [];
        foreach ($organizations as $organization) {
            $organizationPerformanceComparison[] = [
                'id' => $organization->id,
                'name' => $organization->name,
                'clientCount' => $this->clientRepository->countByOrganization($organization->id),
                'therapistCount' => $this->therapistRepository->countByOrganization($organization->id),
                'diaryCardCompletionRate' => $this->diaryCardRepository->getCompletionRateByOrganization($organization->id),
                'avgClientRetention' => $this->clientRepository->getAverageRetentionByOrganization($organization->id),
                'clinicalOutcomes' => $this->clientRepository->getClinicalOutcomesByOrganization($organization->id),
                'clientSatisfaction' => $this->clientRepository->getClientSatisfactionByOrganization($organization->id),
                'avgTreatmentDuration' => $this->clientRepository->getAverageTreatmentDurationByOrganization($organization->id),
            ];
        }
        
        // Sort organizations by performance (using a composite score)
        usort($organizationPerformanceComparison, function($a, $b) {
            $scoreA = ($a['diaryCardCompletionRate'] * 0.3) + 
                     ($a['avgClientRetention'] * 0.3) + 
                     ($a['clinicalOutcomes'] * 0.4);
            
            $scoreB = ($b['diaryCardCompletionRate'] * 0.3) + 
                     ($b['avgClientRetention'] * 0.3) + 
                     ($b['clinicalOutcomes'] * 0.4);
            
            return $scoreB <=> $scoreA; // Sort descending
        });
        
        // Compare treatment approaches across all organizations
        $treatmentApproachEffectiveness = $this->clientRepository->compareTreatmentApproachesAcrossOrganizations();
        
        // Get client retention rates across organizations
        $clientRetentionRates = $this->clientRepository->getClientRetentionRatesByOrganization();
        
        // Get regional performance comparisons
        $regionalPerformance = $this->organizationRepository->getPerformanceMetricsByRegion();
        
        return [
            'organizationPerformanceComparison' => $organizationPerformanceComparison,
            'treatmentApproachEffectiveness' => $treatmentApproachEffectiveness,
            'clientRetentionRates' => $clientRetentionRates,
            'regionalPerformance' => $regionalPerformance,
            'bestPracticesIdentified' => $this->identifyBestPractices($organizationPerformanceComparison),
        ];
    }
    
    /**
     * Identify best practices from top performing organizations.
     */
    private function identifyBestPractices(array $organizationPerformance): array
    {
        // Take top 3 organizations
        $topOrganizations = array_slice($organizationPerformance, 0, 3);
        
        $bestPractices = [];
        
        foreach ($topOrganizations as $org) {
            // Get the practices and policies from the top organizations
            $orgPractices = $this->organizationRepository->getOrganizationPractices($org['id']);
            
            // Add each practice with the organization that uses it
            foreach ($orgPractices as $practice) {
                $bestPractices[] = [
                    'practice' => $practice['name'],
                    'description' => $practice['description'],
                    'organization' => $org['name'],
                    'effectivenessScore' => $practice['effectiveness_score'],
                    'implementationDifficulty' => $practice['implementation_difficulty'],
                ];
            }
        }
        
        // Sort by effectiveness score
        usort($bestPractices, function($a, $b) {
            return $b['effectivenessScore'] <=> $a['effectivenessScore'];
        });
        
        return $bestPractices;
    }
}
