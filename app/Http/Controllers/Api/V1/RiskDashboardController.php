<?php

namespace App\Http\Controllers\Api\V1;

use App\Application\Queries\Dashboard\GetRiskDashboardQuery;
use App\Application\Queries\QueryBusInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RiskDashboardController extends Controller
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
     * Get the risk dashboard data.
     */
    public function getDashboard(Request $request): JsonResponse
    {
        try {
            $query = new GetRiskDashboardQuery(
                $request->input('organization_id'),
                $request->input('therapist_id'),
                $request->input('risk_type'),
                $request->input('risk_level'),
                $request->input('start_date'),
                $request->input('end_date'),
                $request->boolean('active_only', true)
            );

            $dashboardDto = $this->queryBus->handle($query);

            return response()->json([
                'success' => true,
                'data' => $dashboardDto->toArray(),
                'meta' => [
                    'filters' => [
                        'organization_id' => $request->input('organization_id'),
                        'therapist_id' => $request->input('therapist_id'),
                        'risk_type' => $request->input('risk_type'),
                        'risk_level' => $request->input('risk_level'),
                        'start_date' => $request->input('start_date'),
                        'end_date' => $request->input('end_date'),
                        'active_only' => $request->boolean('active_only', true),
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving risk dashboard data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get high risk clients for the dashboard.
     */
    public function getHighRiskClients(Request $request): JsonResponse
    {
        try {
            $query = new GetRiskDashboardQuery(
                $request->input('organization_id'),
                $request->input('therapist_id'),
                $request->input('risk_type'),
                $request->input('risk_level'),
                $request->input('start_date'),
                $request->input('end_date'),
                $request->boolean('active_only', true)
            );

            $dashboardDto = $this->queryBus->handle($query);

            return response()->json([
                'success' => true,
                'data' => $dashboardDto->highRiskClients,
                'meta' => [
                    'total' => count($dashboardDto->highRiskClients),
                    'filters' => [
                        'organization_id' => $request->input('organization_id'),
                        'therapist_id' => $request->input('therapist_id'),
                        'risk_type' => $request->input('risk_type'),
                        'risk_level' => $request->input('risk_level'),
                        'start_date' => $request->input('start_date'),
                        'end_date' => $request->input('end_date'),
                        'active_only' => $request->boolean('active_only', true),
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving high risk clients: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get critical risk assessments for the dashboard.
     */
    public function getCriticalRiskAssessments(Request $request): JsonResponse
    {
        try {
            $query = new GetRiskDashboardQuery(
                $request->input('organization_id'),
                $request->input('therapist_id'),
                $request->input('risk_type'),
                $request->input('risk_level'),
                $request->input('start_date'),
                $request->input('end_date'),
                $request->boolean('active_only', true)
            );

            $dashboardDto = $this->queryBus->handle($query);

            return response()->json([
                'success' => true,
                'data' => $dashboardDto->criticalRiskAssessments,
                'meta' => [
                    'total' => count($dashboardDto->criticalRiskAssessments),
                    'filters' => [
                        'organization_id' => $request->input('organization_id'),
                        'therapist_id' => $request->input('therapist_id'),
                        'risk_type' => $request->input('risk_type'),
                        'risk_level' => $request->input('risk_level'),
                        'start_date' => $request->input('start_date'),
                        'end_date' => $request->input('end_date'),
                        'active_only' => $request->boolean('active_only', true),
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving critical risk assessments: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get recent alerts for the dashboard.
     */
    public function getRecentAlerts(Request $request): JsonResponse
    {
        try {
            $query = new GetRiskDashboardQuery(
                $request->input('organization_id'),
                $request->input('therapist_id'),
                $request->input('risk_type'),
                $request->input('risk_level'),
                $request->input('start_date'),
                $request->input('end_date'),
                $request->boolean('active_only', true)
            );

            $dashboardDto = $this->queryBus->handle($query);

            return response()->json([
                'success' => true,
                'data' => $dashboardDto->recentAlerts,
                'meta' => [
                    'total' => count($dashboardDto->recentAlerts),
                    'filters' => [
                        'organization_id' => $request->input('organization_id'),
                        'therapist_id' => $request->input('therapist_id'),
                        'risk_type' => $request->input('risk_type'),
                        'risk_level' => $request->input('risk_level'),
                        'start_date' => $request->input('start_date'),
                        'end_date' => $request->input('end_date'),
                        'active_only' => $request->boolean('active_only', true),
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving recent alerts: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get risk distribution data for the dashboard.
     */
    public function getRiskDistribution(Request $request): JsonResponse
    {
        try {
            $query = new GetRiskDashboardQuery(
                $request->input('organization_id'),
                $request->input('therapist_id'),
                $request->input('risk_type'),
                $request->input('risk_level'),
                $request->input('start_date'),
                $request->input('end_date'),
                $request->boolean('active_only', true)
            );

            $dashboardDto = $this->queryBus->handle($query);

            return response()->json([
                'success' => true,
                'data' => $dashboardDto->riskDistribution,
                'meta' => [
                    'filters' => [
                        'organization_id' => $request->input('organization_id'),
                        'therapist_id' => $request->input('therapist_id'),
                        'risk_type' => $request->input('risk_type'),
                        'risk_level' => $request->input('risk_level'),
                        'start_date' => $request->input('start_date'),
                        'end_date' => $request->input('end_date'),
                        'active_only' => $request->boolean('active_only', true),
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving risk distribution data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get risk trends data for the dashboard.
     */
    public function getRiskTrends(Request $request): JsonResponse
    {
        try {
            $query = new GetRiskDashboardQuery(
                $request->input('organization_id'),
                $request->input('therapist_id'),
                $request->input('risk_type'),
                $request->input('risk_level'),
                $request->input('start_date'),
                $request->input('end_date'),
                $request->boolean('active_only', true)
            );

            $dashboardDto = $this->queryBus->handle($query);

            return response()->json([
                'success' => true,
                'data' => $dashboardDto->riskTrends,
                'meta' => [
                    'filters' => [
                        'organization_id' => $request->input('organization_id'),
                        'therapist_id' => $request->input('therapist_id'),
                        'risk_type' => $request->input('risk_type'),
                        'risk_level' => $request->input('risk_level'),
                        'start_date' => $request->input('start_date'),
                        'end_date' => $request->input('end_date'),
                        'active_only' => $request->boolean('active_only', true),
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving risk trends data: ' . $e->getMessage(),
            ], 500);
        }
    }
}
