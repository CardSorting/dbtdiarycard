<?php

namespace App\Http\Controllers\Api\V1;

use App\Application\Commands\CommandBusInterface;
use App\Application\Commands\DiaryCard\AssessRiskFromDiaryCardCommand;
use App\Application\Commands\Risk\UpdateRiskLevelCommand;
use App\Application\DTOs\Risk\RiskAssessmentDto;
use App\Domain\Enums\RiskLevel;
use App\Domain\Enums\RiskType;
use App\Domain\Repositories\Interfaces\RiskAssessmentRepositoryInterface;
use App\Domain\Services\RiskAssessmentService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RiskMonitoringController extends Controller
{
    /**
     * @var CommandBusInterface
     */
    private CommandBusInterface $commandBus;

    /**
     * @var RiskAssessmentService
     */
    private RiskAssessmentService $riskAssessmentService;

    /**
     * @var RiskAssessmentRepositoryInterface
     */
    private RiskAssessmentRepositoryInterface $riskAssessmentRepository;

    /**
     * Create a new RiskMonitoringController instance.
     */
    public function __construct(
        CommandBusInterface $commandBus,
        RiskAssessmentService $riskAssessmentService,
        RiskAssessmentRepositoryInterface $riskAssessmentRepository
    ) {
        $this->commandBus = $commandBus;
        $this->riskAssessmentService = $riskAssessmentService;
        $this->riskAssessmentRepository = $riskAssessmentRepository;
    }

    /**
     * Get all risk assessments for a client.
     *
     * @param Request $request
     * @param string $clientId
     * @return JsonResponse
     */
    public function getClientRiskAssessments(Request $request, string $clientId): JsonResponse
    {
        try {
            $filters = [];
            
            if ($request->has('risk_type')) {
                $filters['risk_type'] = $request->input('risk_type');
            }
            
            if ($request->has('is_active')) {
                $filters['is_active'] = $request->boolean('is_active');
            }
            
            if ($request->has('start_date')) {
                $filters['start_date'] = $request->input('start_date');
            }
            
            if ($request->has('end_date')) {
                $filters['end_date'] = $request->input('end_date');
            }
            
            $client = \App\Domain\Entities\Client::find($clientId);
            
            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client not found',
                ], 404);
            }
            
            $assessments = $this->riskAssessmentRepository->findByClient($client, $filters);
            $includeFactors = $request->boolean('include_factors', false);
            $includeAlerts = $request->boolean('include_alerts', false);
            
            $assessmentDtos = RiskAssessmentDto::fromEntities($assessments, $includeFactors, $includeAlerts);
            
            return response()->json([
                'success' => true,
                'data' => $assessmentDtos,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving risk assessments: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get the latest risk assessments for a client.
     *
     * @param string $clientId
     * @return JsonResponse
     */
    public function getClientLatestRiskAssessments(string $clientId): JsonResponse
    {
        try {
            $client = \App\Domain\Entities\Client::find($clientId);
            
            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client not found',
                ], 404);
            }
            
            $assessments = $this->riskAssessmentRepository->findLatestByClient($client);
            $assessmentDtos = RiskAssessmentDto::fromEntities($assessments, true, true);
            
            return response()->json([
                'success' => true,
                'data' => $assessmentDtos,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving latest risk assessments: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all clients with high risk.
     *
     * @return JsonResponse
     */
    public function getHighRiskClients(): JsonResponse
    {
        try {
            $clients = $this->riskAssessmentRepository->findClientsWithHighRisk();
            
            $clientsWithRiskData = [];
            foreach ($clients as $client) {
                $latestAssessments = $this->riskAssessmentRepository->findByClient($client, [
                    'is_active' => true,
                ]);
                
                $riskLevels = [];
                $highestRiskLevel = null;
                $highestSeverity = 0;
                $highestRiskType = null;
                
                foreach ($latestAssessments as $assessment) {
                    $riskLevels[$assessment->risk_type->value] = [
                        'level' => $assessment->risk_level->value,
                        'label' => $assessment->risk_level->label(),
                        'color_class' => $assessment->risk_level->colorClass(),
                        'requires_attention' => $assessment->requiresImmediateAction(),
                    ];
                    
                    if ($assessment->risk_level->severity() > $highestSeverity) {
                        $highestSeverity = $assessment->risk_level->severity();
                        $highestRiskLevel = $assessment->risk_level->value;
                        $highestRiskType = $assessment->risk_type->value;
                    }
                }
                
                $clientsWithRiskData[] = [
                    'id' => $client->id,
                    'name' => $client->name,
                    'risk_levels' => $riskLevels,
                    'highest_risk_level' => $highestRiskLevel,
                    'highest_risk_type' => $highestRiskType,
                ];
            }
            
            return response()->json([
                'success' => true,
                'data' => $clientsWithRiskData,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving high risk clients: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all critical risk assessments.
     *
     * @return JsonResponse
     */
    public function getCriticalRiskAssessments(): JsonResponse
    {
        try {
            $assessments = $this->riskAssessmentRepository->findCriticalRiskAssessments();
            $assessmentDtos = RiskAssessmentDto::fromEntities($assessments, true, true);
            
            return response()->json([
                'success' => true,
                'data' => $assessmentDtos,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving critical risk assessments: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a risk level.
     *
     * @param Request $request
     * @param string $assessmentId
     * @return JsonResponse
     */
    public function updateRiskLevel(Request $request, string $assessmentId): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'risk_level' => 'required|string|in:low,moderate,high,critical',
                'reason' => 'required|string|max:1000',
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }
            
            $riskLevel = RiskLevel::from($request->input('risk_level'));
            $reason = $request->input('reason');
            
            $command = new UpdateRiskLevelCommand(
                $assessmentId,
                $riskLevel,
                $reason,
                Auth::id()
            );
            
            $assessment = $this->commandBus->handle($command);
            
            return response()->json([
                'success' => true,
                'data' => RiskAssessmentDto::fromEntity($assessment, true, true),
                'message' => 'Risk level updated successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating risk level: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Assess risk from a diary card.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function assessRiskFromDiaryCard(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'diary_card_id' => 'required|string|exists:diary_cards,id',
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }
            
            $command = new AssessRiskFromDiaryCardCommand(
                $request->input('diary_card_id')
            );
            
            $assessments = $this->commandBus->handle($command);
            
            return response()->json([
                'success' => true,
                'data' => RiskAssessmentDto::fromEntities($assessments, true, true),
                'message' => 'Risk assessment completed successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error assessing risk: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get risk trend for a client.
     *
     * @param Request $request
     * @param string $clientId
     * @return JsonResponse
     */
    public function getRiskTrend(Request $request, string $clientId): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'risk_type' => 'required|string|in:self_harm,suicide,substance,emotional,overall',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }
            
            $client = \App\Domain\Entities\Client::find($clientId);
            
            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client not found',
                ], 404);
            }
            
            $riskType = RiskType::from($request->input('risk_type'));
            $startDate = new \DateTime($request->input('start_date'));
            $endDate = new \DateTime($request->input('end_date'));
            
            $trend = $this->riskAssessmentService->getRiskTrend($client, $riskType, $startDate, $endDate);
            
            return response()->json([
                'success' => true,
                'data' => $trend,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving risk trend: ' . $e->getMessage(),
            ], 500);
        }
    }
}
