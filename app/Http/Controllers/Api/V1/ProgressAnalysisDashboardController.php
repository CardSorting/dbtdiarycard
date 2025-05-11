<?php

namespace App\Http\Controllers\Api\V1;

use App\Application\Queries\Dashboard\GetWorthDashboardQuery;
use App\Application\Queries\QueryBusInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProgressAnalysisDashboardController extends Controller
{
    private QueryBusInterface $queryBus;
    
    /**
     * Create a new controller instance.
     */
    public function __construct(QueryBusInterface $queryBus)
    {
        $this->queryBus = $queryBus;
    }
    
    /**
     * Get the WORTH dashboard data.
     */
    public function getDashboardData(Request $request): JsonResponse
    {
        // Validate request
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'risk_level' => 'nullable|integer|min:1|max:5',
            'metric_types' => 'nullable|array',
            'metric_types.*' => 'string',
            'therapist_id' => 'nullable|integer|exists:therapists,id',
            'organization_id' => 'nullable|integer|exists:organizations,id',
        ]);
        
        // Create filters from request
        $filters = [
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'risk_level' => $request->input('risk_level'),
            'metric_types' => $request->input('metric_types', []),
            'therapist_id' => $request->input('therapist_id'),
            'organization_id' => $request->input('organization_id'),
        ];
        
        // Dispatch query to get dashboard data
        $dashboardData = $this->queryBus->dispatch(new GetWorthDashboardQuery($filters));
        
        return response()->json([
            'success' => true,
            'data' => $dashboardData,
        ]);
    }
    
    /**
     * Get available filter options for the dashboard.
     */
    public function getFilterOptions(): JsonResponse
    {
        // Get all metric types from the MetricType enum
        $metricTypes = collect(\App\Domain\Enums\MetricType::cases())->map(function ($case) {
            return [
                'value' => $case->value,
                'label' => ucwords(str_replace('_', ' ', $case->value))
            ];
        })->values();
        
        // Get risk levels
        $riskLevels = [
            ['value' => 1, 'label' => 'Very Low'],
            ['value' => 2, 'label' => 'Low'],
            ['value' => 3, 'label' => 'Moderate'],
            ['value' => 4, 'label' => 'High'],
            ['value' => 5, 'label' => 'Very High'],
        ];
        
        return response()->json([
            'success' => true,
            'data' => [
                'metricTypes' => $metricTypes,
                'riskLevels' => $riskLevels,
            ]
        ]);
    }
}
