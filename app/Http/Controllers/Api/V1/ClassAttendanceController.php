<?php

namespace App\Http\Controllers\Api\V1;

use App\Application\Commands\Attendance\RecordAttendanceCommand;
use App\Application\Commands\ClassSchedule\CreateClassScheduleCommand;
use App\Application\Queries\ClassInstance\GetClassesByGenderQuery;
use App\Http\Controllers\Controller;
use App\Infrastructure\CommandBus;
use App\Infrastructure\QueryBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ClassAttendanceController extends Controller
{
    protected CommandBus $commandBus;
    protected QueryBus $queryBus;

    /**
     * Create a new ClassAttendanceController instance.
     *
     * @param CommandBus $commandBus
     * @param QueryBus $queryBus
     */
    public function __construct(CommandBus $commandBus, QueryBus $queryBus)
    {
        $this->commandBus = $commandBus;
        $this->queryBus = $queryBus;
    }

    /**
     * Create a new class schedule.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function createClassSchedule(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'location' => 'nullable|string|max:255',
                'start_time' => 'required|string|regex:/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/',
                'end_time' => 'required|string|regex:/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/',
                'gender_restriction' => 'required|string|in:male,female,all',
                'recurrence_pattern' => 'required|string|in:daily,weekly,monthly,custom,one-time',
                'recurrence_config' => 'required|array',
                'is_active' => 'boolean',
                'generate_until' => 'nullable|date',
            ]);

            $generateUntil = null;
            if (isset($validated['generate_until'])) {
                $generateUntil = new \DateTime($validated['generate_until']);
            }

            $command = new CreateClassScheduleCommand(
                $validated['name'],
                $validated['description'] ?? null,
                $validated['location'] ?? null,
                $validated['start_time'],
                $validated['end_time'],
                $validated['gender_restriction'],
                $validated['recurrence_pattern'],
                $validated['recurrence_config'],
                $validated['is_active'] ?? true,
                $generateUntil
            );

            $result = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'data' => $result,
                'message' => 'Class schedule created successfully',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        } catch (\Exception $e) {
            Log::error('Error creating class schedule: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the class schedule',
            ], 500);
        }
    }

    /**
     * Get classes by gender.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getClassesByGender(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'gender' => 'required|string|in:male,female',
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date',
                'residential_only' => 'boolean',
                'include_completed' => 'boolean',
            ]);

            $startDate = isset($validated['start_date']) ? new \DateTime($validated['start_date']) : null;
            $endDate = isset($validated['end_date']) ? new \DateTime($validated['end_date']) : null;

            $query = new GetClassesByGenderQuery(
                $validated['gender'],
                $startDate,
                $endDate,
                $validated['residential_only'] ?? true,
                $validated['include_completed'] ?? false
            );

            $result = $this->queryBus->dispatch($query);

            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error getting classes by gender: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while retrieving classes',
            ], 500);
        }
    }

    /**
     * Record attendance for a client.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function recordAttendance(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'client_id' => 'required|string|uuid',
                'class_instance_id' => 'required|string|uuid',
                'notes' => 'nullable|string',
            ]);

            $command = new RecordAttendanceCommand(
                $validated['client_id'],
                $validated['class_instance_id'],
                $request->user()->id, // Current authenticated user
                $validated['notes'] ?? null
            );

            $result = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'data' => $result,
                'message' => 'Attendance recorded successfully',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        } catch (\Exception $e) {
            Log::error('Error recording attendance: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while recording attendance',
            ], 500);
        }
    }
}
