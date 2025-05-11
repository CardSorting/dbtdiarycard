<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Entities\CaseManager;
use App\Domain\Repositories\Interfaces\CaseManagerRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class CaseManagerRepository extends BaseRepository implements CaseManagerRepositoryInterface
{
    /**
     * CaseManagerRepository constructor.
     */
    public function __construct(CaseManager $model)
    {
        parent::__construct($model);
    }
    
    /**
     * Find by organization ID.
     */
    public function findByOrganization(int $organizationId, array $orderBy = [], int $limit = null): Collection
    {
        $query = $this->model->where('organization_id', $organizationId);
        
        // Apply order by
        foreach ($orderBy as $column => $direction) {
            $query->orderBy($column, $direction);
        }
        
        // Apply limit
        if ($limit) {
            $query->limit($limit);
        }
        
        return $query->get();
    }
    
    /**
     * Count by organization ID.
     */
    public function countByOrganization(int $organizationId): int
    {
        return $this->model->where('organization_id', $organizationId)->count();
    }
    
    /**
     * Find case managers by client ID.
     */
    public function findByClient(int $clientId, array $orderBy = [], int $limit = null): Collection
    {
        $query = $this->model->whereHas('clients', function ($query) use ($clientId) {
            $query->where('id', $clientId);
        });
        
        // Apply order by
        foreach ($orderBy as $column => $direction) {
            $query->orderBy($column, $direction);
        }
        
        // Apply limit
        if ($limit) {
            $query->limit($limit);
        }
        
        return $query->get();
    }
    
    /**
     * Get appointments by case manager.
     */
    public function getAppointmentsByCaseManager(int $caseManagerId, Carbon $startDate, Carbon $endDate): Collection
    {
        // This is a placeholder implementation that would need to be customized
        // based on how appointments are actually stored in your system
        
        // For example, if you have an appointments table:
        // return \App\Domain\Entities\Appointment::where('case_manager_id', $caseManagerId)
        //     ->whereBetween('appointment_date', [$startDate, $endDate])
        //     ->orderBy('appointment_date')
        //     ->get();
        
        // For now, we'll return an empty collection
        return new Collection();
    }
    
    /**
     * Get stage progressions by case manager.
     */
    public function getStageProgressionsByCaseManager(int $caseManagerId, Carbon $startDate): array
    {
        // Query for client stage changes within the given time period
        $stageChangeEvents = \DB::table('client_stage_changes')
            ->join('clients', 'client_stage_changes.client_id', '=', 'clients.id')
            ->join('users', 'clients.user_id', '=', 'users.id')
            ->where('clients.case_manager_id', $caseManagerId)
            ->where('client_stage_changes.created_at', '>=', $startDate)
            ->select(
                'client_stage_changes.id',
                'client_stage_changes.client_id',
                'users.name as client_name',
                'client_stage_changes.from_stage',
                'client_stage_changes.to_stage',
                'client_stage_changes.created_at as date'
            )
            ->orderBy('client_stage_changes.created_at', 'desc')
            ->get();
        
        // Group by from_stage and to_stage to get counts
        $progressions = [];
        foreach ($stageChangeEvents as $change) {
            $key = $change->from_stage . '_to_' . $change->to_stage;
            if (!isset($progressions[$key])) {
                $progressions[$key] = [
                    'from_stage' => $change->from_stage,
                    'to_stage' => $change->to_stage,
                    'count' => 0
                ];
            }
            $progressions[$key]['count']++;
        }
        
        return [
            'progressions' => array_values($progressions),
            'clients' => $stageChangeEvents->map(function ($change) {
                return [
                    'client_id' => $change->client_id,
                    'client_name' => $change->client_name,
                    'from_stage' => $change->from_stage,
                    'to_stage' => $change->to_stage,
                    'date' => $change->date->format('Y-m-d')
                ];
            })->toArray()
        ];
    }
    
    /**
     * Get average treatment duration by case manager.
     */
    public function getAverageTreatmentDurationByCaseManager(int $caseManagerId): int
    {
        // Calculate average duration between start_date and either end_date or current date
        $now = Carbon::now();
        
        $clients = \App\Domain\Entities\Client::where('case_manager_id', $caseManagerId)
            ->whereNotNull('start_date')
            ->get();
            
        if ($clients->isEmpty()) {
            return 0;
        }
        
        $totalDays = 0;
        $clientCount = 0;
        
        foreach ($clients as $client) {
            $endDate = $client->end_date ? Carbon::parse($client->end_date) : $now;
            $startDate = Carbon::parse($client->start_date);
            
            $totalDays += $startDate->diffInDays($endDate);
            $clientCount++;
        }
        
        return $clientCount > 0 ? (int)($totalDays / $clientCount) : 0;
    }
    
    /**
     * Get progress by stage for case manager.
     */
    public function getProgressByStageForCaseManager(int $caseManagerId): array
    {
        // Group clients by stage and calculate average progress
        $clientsByStage = \App\Domain\Entities\Client::where('case_manager_id', $caseManagerId)
            ->get()
            ->groupBy('stage');
        
        $result = [];
        
        foreach ($clientsByStage as $stage => $clients) {
            // Calculate average progress for this stage using assessment data
            $totalProgress = 0;
            $validClientCount = 0;
            
            foreach ($clients as $client) {
                // Get latest assessment for this client
                $latestAssessment = \DB::table('client_assessments')
                    ->where('client_id', $client->id)
                    ->orderBy('created_at', 'desc')
                    ->first();
                
                if ($latestAssessment && isset($latestAssessment->progress_score)) {
                    $totalProgress += $latestAssessment->progress_score;
                    $validClientCount++;
                }
            }
            
            $avgProgress = $validClientCount > 0 ? $totalProgress / $validClientCount : 0;
            
            $result[$stage] = [
                'clients' => count($clients),
                'avg_progress' => round($avgProgress, 2)
            ];
        }
        
        return $result;
    }
    
    /**
     * Get behavioral notes by case manager.
     */
    public function getBehavioralNotesByCaseManager(int $caseManagerId): Collection
    {
        // In a real implementation, this would query behavioral notes
        // for clients assigned to this case manager
        
        return \App\Domain\Entities\BehavioralNote::whereHas('client', function ($query) use ($caseManagerId) {
            $query->where('case_manager_id', $caseManagerId);
        })->with('client.user')->orderBy('created_at', 'desc');
    }
    
    /**
     * Get UA tests by case manager.
     */
    public function getUATestsByCaseManager(int $caseManagerId): Collection
    {
        // In a real implementation, this would query UA tests
        // for clients assigned to this case manager
        
        return \App\Domain\Entities\UaTest::whereHas('client', function ($query) use ($caseManagerId) {
            $query->where('case_manager_id', $caseManagerId);
        })->with('client.user')->orderBy('created_at', 'desc');
    }
    
    /**
     * Get breathalyzer tests by case manager.
     */
    public function getBreathalyzerTestsByCaseManager(int $caseManagerId): Collection
    {
        // In a real implementation, this would query breathalyzer tests
        // for clients assigned to this case manager
        
        return \App\Domain\Entities\BreathalyzerTest::whereHas('client', function ($query) use ($caseManagerId) {
            $query->where('case_manager_id', $caseManagerId);
        })->with('client.user')->orderBy('created_at', 'desc');
    }
    
    /**
     * Get behavior entries by case manager.
     */
    public function getBehaviorEntriesByCaseManager(int $caseManagerId, Carbon $startDate): Collection
    {
        // In a real implementation, this would query behavior entries
        // for clients assigned to this case manager
        
        return \App\Domain\Entities\BehaviorEntry::whereHas('dailyEntry.diaryCard.client', function ($query) use ($caseManagerId) {
            $query->where('case_manager_id', $caseManagerId);
        })->where('created_at', '>=', $startDate)->get();
    }
    
    /**
     * Get recent stage changes by case manager.
     */
    public function getRecentStageChangesByCaseManager(int $caseManagerId, int $limit = 10): array
    {
        // Get recent stage changes for clients under this case manager
        return \DB::table('client_stage_changes')
            ->join('clients', 'client_stage_changes.client_id', '=', 'clients.id')
            ->join('users', 'clients.user_id', '=', 'users.id')
            ->where('clients.case_manager_id', $caseManagerId)
            ->select(
                'client_stage_changes.client_id',
                'users.name as client_name',
                'client_stage_changes.from_stage',
                'client_stage_changes.to_stage',
                'client_stage_changes.created_at as date'
            )
            ->orderBy('client_stage_changes.created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($change) {
                return [
                    'client_id' => $change->client_id,
                    'client_name' => $change->client_name,
                    'from_stage' => $change->from_stage,
                    'to_stage' => $change->to_stage,
                    'date' => $change->date->format('Y-m-d')
                ];
            })
            ->toArray();
    }
}
