<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Entities\ClientMilestone;
use App\Domain\Enums\MilestoneType;
use App\Domain\Repositories\Interfaces\ClientMilestoneRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ClientMilestoneRepository implements ClientMilestoneRepositoryInterface
{
    /**
     * Find a client milestone by its ID.
     */
    public function findById(string $id): ?ClientMilestone
    {
        return ClientMilestone::find($id);
    }
    
    /**
     * Get all milestones for a specific client.
     */
    public function getByClientId(string $clientId): Collection
    {
        return ClientMilestone::where('client_id', $clientId)
            ->orderBy('achieved_date', 'desc')
            ->get();
    }
    
    /**
     * Get milestones of a specific type for a client.
     */
    public function getByClientIdAndType(string $clientId, MilestoneType $milestoneType): Collection
    {
        return ClientMilestone::where('client_id', $clientId)
            ->where('milestone_type', $milestoneType->value)
            ->orderBy('achieved_date', 'desc')
            ->get();
    }
    
    /**
     * Get the most recent milestone for a client.
     */
    public function getMostRecentForClient(string $clientId): ?ClientMilestone
    {
        return ClientMilestone::where('client_id', $clientId)
            ->orderBy('achieved_date', 'desc')
            ->first();
    }
    
    /**
     * Get milestones achieved within a specific date range.
     */
    public function getByDateRange(Carbon $startDate, Carbon $endDate): Collection
    {
        return ClientMilestone::whereBetween('achieved_date', [$startDate, $endDate])
            ->orderBy('achieved_date', 'desc')
            ->get();
    }
    
    /**
     * Get significant milestones for a client.
     */
    public function getSignificantMilestones(string $clientId): Collection
    {
        return ClientMilestone::where('client_id', $clientId)
            ->where('is_significant', true)
            ->orderBy('achieved_date', 'desc')
            ->get();
    }
    
    /**
     * Get milestones related to a specific progress analysis.
     */
    public function getByProgressAnalysisId(string $progressAnalysisId): Collection
    {
        return ClientMilestone::where('progress_analysis_id', $progressAnalysisId)
            ->orderBy('achieved_date', 'desc')
            ->get();
    }
    
    /**
     * Save a client milestone.
     */
    public function save(ClientMilestone $clientMilestone): ClientMilestone
    {
        $clientMilestone->save();
        return $clientMilestone;
    }
    
    /**
     * Delete a client milestone.
     */
    public function delete(string $id): bool
    {
        $milestone = $this->findById($id);
        if (!$milestone) {
            return false;
        }
        
        return $milestone->delete();
    }
    
    /**
     * Get the count of milestones by type for a specific client.
     */
    public function getCountByTypeForClient(string $clientId): array
    {
        $milestones = $this->getByClientId($clientId);
        
        $counts = [];
        foreach (MilestoneType::cases() as $type) {
            $counts[$type->value] = $milestones->filter(function ($milestone) use ($type) {
                return $milestone->milestone_type === $type;
            })->count();
        }
        
        return $counts;
    }
    
    /**
     * Get clients who have achieved a specific milestone type.
     */
    public function getClientsWithMilestoneType(MilestoneType $milestoneType): Collection
    {
        return DB::table('clients')
            ->join('client_milestones', 'clients.id', '=', 'client_milestones.client_id')
            ->where('client_milestones.milestone_type', $milestoneType->value)
            ->select('clients.*')
            ->distinct()
            ->get();
    }
    
    /**
     * Get the trend of milestone achievements over time for a specific client.
     */
    public function getMilestoneTrendForClient(string $clientId, ?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $query = ClientMilestone::where('client_id', $clientId);
        
        if ($startDate && $endDate) {
            $query->whereBetween('achieved_date', [$startDate, $endDate]);
        }
        
        $milestones = $query->orderBy('achieved_date', 'asc')->get();
        
        $trendData = [];
        $categories = [];
        
        foreach ($milestones as $milestone) {
            $date = $milestone->achieved_date->format('Y-m-d');
            $category = $this->getMilestoneCategory($milestone);
            
            if (!isset($trendData[$date])) {
                $trendData[$date] = array_fill_keys(array_keys($categories), 0);
            }
            
            if (!isset($categories[$category])) {
                $categories[$category] = true;
                
                // Initialize this category for all existing dates
                foreach (array_keys($trendData) as $existingDate) {
                    $trendData[$existingDate][$category] = 0;
                }
            }
            
            $trendData[$date][$category]++;
        }
        
        // Format data for easier consumption by charts
        $result = [];
        foreach ($trendData as $date => $categoryCounts) {
            $item = ['date' => $date];
            foreach ($categoryCounts as $category => $count) {
                $item[$category] = $count;
            }
            $result[] = $item;
        }
        
        return [
            'categories' => array_keys($categories),
            'data' => $result,
        ];
    }
    
    /**
     * Get milestone statistics for reporting purposes.
     */
    public function getMilestoneStatistics(?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $query = ClientMilestone::query();
        
        if ($startDate && $endDate) {
            $query->whereBetween('achieved_date', [$startDate, $endDate]);
        }
        
        $milestones = $query->get();
        
        $totalCount = $milestones->count();
        $significantCount = $milestones->where('is_significant', true)->count();
        
        $typeBreakdown = [];
        foreach (MilestoneType::cases() as $type) {
            $count = $milestones->filter(function ($milestone) use ($type) {
                return $milestone->milestone_type === $type;
            })->count();
            
            $typeBreakdown[$type->value] = [
                'count' => $count,
                'percentage' => $totalCount > 0 ? round(($count / $totalCount) * 100, 2) : 0,
            ];
        }
        
        $categoryBreakdown = [];
        foreach ($milestones as $milestone) {
            $category = $this->getMilestoneCategory($milestone);
            if (!isset($categoryBreakdown[$category])) {
                $categoryBreakdown[$category] = 0;
            }
            $categoryBreakdown[$category]++;
        }
        
        foreach ($categoryBreakdown as $category => $count) {
            $categoryBreakdown[$category] = [
                'count' => $count,
                'percentage' => $totalCount > 0 ? round(($count / $totalCount) * 100, 2) : 0,
            ];
        }
        
        return [
            'totalCount' => $totalCount,
            'significantCount' => $significantCount,
            'significantPercentage' => $totalCount > 0 ? round(($significantCount / $totalCount) * 100, 2) : 0,
            'typeBreakdown' => $typeBreakdown,
            'categoryBreakdown' => $categoryBreakdown,
        ];
    }
    
    /**
     * Helper method to get the category for a milestone.
     */
    private function getMilestoneCategory(ClientMilestone $milestone): string
    {
        if ($milestone->isEmotionalRegulation()) {
            return 'Emotional Regulation';
        }
        
        if ($milestone->isUrgeManagement()) {
            return 'Urge Management';
        }
        
        if ($milestone->isBehavioralChange()) {
            return 'Behavioral Change';
        }
        
        if ($milestone->isSkillsUtilization()) {
            return 'Skills Utilization';
        }
        
        if ($milestone->isTreatmentProgression()) {
            return 'Treatment Progression';
        }
        
        return 'Other';
    }
}
