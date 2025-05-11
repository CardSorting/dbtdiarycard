<?php

namespace App\Domain\Repositories\Interfaces;

use App\Domain\Entities\CaseManager;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

interface CaseManagerRepositoryInterface extends RepositoryInterface
{
    /**
     * Find by organization ID.
     */
    public function findByOrganization(int $organizationId, array $orderBy = [], int $limit = null): Collection;
    
    /**
     * Count by organization ID.
     */
    public function countByOrganization(int $organizationId): int;
    
    /**
     * Find case managers by client ID.
     */
    public function findByClient(int $clientId, array $orderBy = [], int $limit = null): Collection;
    
    /**
     * Get appointments by case manager.
     */
    public function getAppointmentsByCaseManager(int $caseManagerId, Carbon $startDate, Carbon $endDate): Collection;
    
    /**
     * Get stage progressions by case manager.
     */
    public function getStageProgressionsByCaseManager(int $caseManagerId, Carbon $startDate): array;
    
    /**
     * Get average treatment duration by case manager.
     */
    public function getAverageTreatmentDurationByCaseManager(int $caseManagerId): int;
    
    /**
     * Get progress by stage for case manager.
     */
    public function getProgressByStageForCaseManager(int $caseManagerId): array;
    
    /**
     * Get behavioral notes by case manager.
     */
    public function getBehavioralNotesByCaseManager(int $caseManagerId): Collection;
    
    /**
     * Get UA tests by case manager.
     */
    public function getUATestsByCaseManager(int $caseManagerId): Collection;
    
    /**
     * Get breathalyzer tests by case manager.
     */
    public function getBreathalyzerTestsByCaseManager(int $caseManagerId): Collection;
    
    /**
     * Get behavior entries by case manager.
     */
    public function getBehaviorEntriesByCaseManager(int $caseManagerId, Carbon $startDate): Collection;
    
    /**
     * Get recent stage changes by case manager.
     */
    public function getRecentStageChangesByCaseManager(int $caseManagerId, int $limit = 10): array;
}
