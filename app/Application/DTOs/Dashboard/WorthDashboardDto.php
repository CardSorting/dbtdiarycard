<?php

namespace App\Application\DTOs\Dashboard;

use App\Domain\Entities\Client;
use App\Domain\Entities\ProgressAnalysis;
use Illuminate\Support\Collection;

class WorthDashboardDto
{
    public Collection $clientsData;
    public Collection $riskLevelDistribution;
    public Collection $metricTypeAverages;
    public Collection $milestoneAchievements;
    public array $filters;
    public int $totalClients;
    public int $averageTreatmentDays;
    
    public function __construct(
        Collection $clientsData,
        Collection $riskLevelDistribution, 
        Collection $metricTypeAverages,
        Collection $milestoneAchievements,
        array $filters,
        int $totalClients,
        int $averageTreatmentDays
    ) {
        $this->clientsData = $clientsData;
        $this->riskLevelDistribution = $riskLevelDistribution;
        $this->metricTypeAverages = $metricTypeAverages;
        $this->milestoneAchievements = $milestoneAchievements;
        $this->filters = $filters;
        $this->totalClients = $totalClients;
        $this->averageTreatmentDays = $averageTreatmentDays;
    }
    
    public static function fromAnalysisData(Collection $clients, Collection $analyses, array $filters): self
    {
        $clientsData = collect();
        $riskLevelDistribution = collect([
            1 => 0, // Very Low
            2 => 0, // Low
            3 => 0, // Moderate
            4 => 0, // High
            5 => 0  // Very High
        ]);
        $metricTypeAverages = collect();
        $milestoneAchievements = collect();
        $totalTreatmentDays = 0;
        
        foreach ($clients as $client) {
            $clientAnalyses = $analyses->where('client_id', $client->id);
            
            if ($clientAnalyses->isEmpty()) {
                continue;
            }
            
            $latestAnalysis = $clientAnalyses->sortByDesc('analysis_date')->first();
            
            // Add to client data
            $clientsData->push([
                'id' => $client->id,
                'name' => $client->user->name,
                'risk_level' => $latestAnalysis->risk_level,
                'estimated_remaining_days' => $latestAnalysis->estimated_remaining_treatment_days,
                'progress' => $latestAnalysis->calculateProgressPercentage(),
                'latest_analysis_date' => $latestAnalysis->analysis_date->format('Y-m-d')
            ]);
            
            // Add to risk level distribution
            $riskLevelDistribution->put($latestAnalysis->risk_level, $riskLevelDistribution->get($latestAnalysis->risk_level, 0) + 1);
            
            // Add to treatment days
            $totalTreatmentDays += $latestAnalysis->estimated_remaining_treatment_days;
            
            // Process metrics for averages
            foreach ($latestAnalysis->metrics_data as $metric) {
                $type = $metric['metricType'] ?? '';
                
                if (!$metricTypeAverages->has($type)) {
                    $metricTypeAverages->put($type, [
                        'count' => 0,
                        'total' => 0,
                        'description' => $metric['description'] ?? $type
                    ]);
                }
                
                $current = $metricTypeAverages->get($type);
                $current['count']++;
                $current['total'] += $metric['value'] ?? 0;
                $metricTypeAverages->put($type, $current);
            }
            
            // Process milestones
            if (isset($latestAnalysis->milestones) && $latestAnalysis->milestones->isNotEmpty()) {
                foreach ($latestAnalysis->milestones as $milestone) {
                    $type = $milestone->type->value;
                    
                    $milestoneAchievements->put(
                        $type, 
                        $milestoneAchievements->get($type, 0) + 1
                    );
                }
            }
        }
        
        // Calculate averages for metrics
        foreach ($metricTypeAverages as $type => $data) {
            if ($data['count'] > 0) {
                $metricTypeAverages->put($type, [
                    'average' => $data['total'] / $data['count'],
                    'description' => $data['description']
                ]);
            } else {
                $metricTypeAverages->forget($type);
            }
        }
        
        // Calculate average treatment days
        $averageTreatmentDays = $clients->count() > 0
            ? (int)($totalTreatmentDays / $clients->count())
            : 0;
        
        return new self(
            $clientsData,
            $riskLevelDistribution,
            $metricTypeAverages,
            $milestoneAchievements,
            $filters,
            $clients->count(),
            $averageTreatmentDays
        );
    }
}
