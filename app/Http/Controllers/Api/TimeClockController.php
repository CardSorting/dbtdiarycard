<?php

namespace App\Http\Controllers\Api;

use App\Application\Commands\CommandBusInterface;
use App\Application\Commands\TimeEntry\ClockInCommand;
use App\Application\Commands\TimeEntry\ClockOutCommand;
use App\Application\Queries\QueryBusInterface;
use App\Application\Queries\TimeEntry\GetUserTimeClockStatusQuery;
use App\Domain\Enums\Permission;
use App\Domain\Repositories\Interfaces\TimeEntryRepositoryInterface;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class TimeClockController extends Controller
{
    /**
     * The command bus.
     *
     * @var CommandBusInterface
     */
    private CommandBusInterface $commandBus;

    /**
     * The query bus.
     *
     * @var QueryBusInterface
     */
    private QueryBusInterface $queryBus;
    
    /**
     * The time entry repository.
     *
     * @var TimeEntryRepositoryInterface
     */
    private $timeEntryRepository;

    /**
     * Create a new controller instance.
     *
     * @param CommandBusInterface $commandBus
     * @param QueryBusInterface $queryBus
     * @param TimeEntryRepositoryInterface $timeEntryRepository
     */
    public function __construct(
        CommandBusInterface $commandBus,
        QueryBusInterface $queryBus,
        TimeEntryRepositoryInterface $timeEntryRepository
    ) {
        $this->commandBus = $commandBus;
        $this->queryBus = $queryBus;
        $this->timeEntryRepository = $timeEntryRepository;
        
        $this->middleware('auth');
    }

    /**
     * Get the current time clock status for the authenticated user.
     *
     * @return JsonResponse
     */
    public function status(): JsonResponse
    {
        $userId = Auth::id();
        
        // Execute the query
        $timeClockStatus = $this->queryBus->handle(new GetUserTimeClockStatusQuery($userId));
        
        return response()->json($timeClockStatus->toArray());
    }

    /**
     * Clock in the authenticated user.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function clockIn(Request $request): JsonResponse
    {
        $userId = Auth::id();
        $user = Auth::user();
        
        // Check if user has permission to clock in
        if (!Gate::check(Permission::ManageOwnTimeEntries->value)) {
            return response()->json(['error' => 'You do not have permission to clock in.'], 403);
        }
        
        // Validate request
        $request->validate([
            'organization_id' => 'required|uuid|exists:organizations,id',
            'notes' => 'nullable|string|max:1000',
        ]);
        
        // Get client IP and set up geolocation data
        $ipAddress = $request->ip();
        $geoLocation = null;
        // In a real app, you might use a geolocation service here
        
        try {
            // Execute command
            $timeEntry = $this->commandBus->handle(new ClockInCommand(
                $userId,
                $request->input('organization_id'),
                $ipAddress,
                $geoLocation,
                $request->input('notes')
            ));
            
            return response()->json([
                'message' => 'Successfully clocked in',
                'time_entry' => [
                    'id' => $timeEntry->id,
                    'clock_in' => $timeEntry->clock_in->toDateTimeString(),
                    'organization_id' => $timeEntry->organization_id,
                ]
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Clock out the authenticated user.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function clockOut(Request $request): JsonResponse
    {
        $userId = Auth::id();
        
        // Check if user has permission to clock out
        if (!Gate::check(Permission::ManageOwnTimeEntries->value)) {
            return response()->json(['error' => 'You do not have permission to clock out.'], 403);
        }
        
        // Validate request
        $request->validate([
            'time_entry_id' => 'nullable|uuid|exists:time_entries,id',
            'notes' => 'nullable|string|max:1000',
        ]);
        
        // Parse clock out time if provided
        $clockOutTime = null;
        if ($request->has('clock_out_time')) {
            try {
                $clockOutTime = new Carbon($request->input('clock_out_time'));
            } catch (\Exception $e) {
                return response()->json(['error' => 'Invalid clock out time format.'], 400);
            }
        }
        
        // Get client IP and geolocation data
        $ipAddress = $request->ip();
        $geoLocation = null;
        // In a real app, you might use a geolocation service here
        
        try {
            // Execute command
            $timeEntry = $this->commandBus->handle(new ClockOutCommand(
                $userId,
                $request->input('time_entry_id'),
                $clockOutTime,
                $ipAddress,
                $geoLocation,
                $request->input('notes')
            ));
            
            return response()->json([
                'message' => 'Successfully clocked out',
                'time_entry' => [
                    'id' => $timeEntry->id,
                    'clock_in' => $timeEntry->clock_in->toDateTimeString(),
                    'clock_out' => $timeEntry->clock_out->toDateTimeString(),
                    'duration' => $timeEntry->getDuration('formatted'),
                    'duration_hours' => $timeEntry->getDuration('hours'),
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Get time entries for a date range (authenticated user's entries by default).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getTimeEntries(Request $request): JsonResponse
    {
        $userId = $request->input('user_id', Auth::id());
        
        // Check permissions - users can always see their own entries
        if ($userId != Auth::id() && !Gate::check(Permission::ViewTimeEntries->value)) {
            return response()->json(['error' => 'You do not have permission to view these time entries.'], 403);
        }
        
        // Validate request
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        
        $startDate = new Carbon($request->input('start_date'));
        $endDate = new Carbon($request->input('end_date'));
        
        // Default to viewing current user's entries
        $entries = $this->timeEntryRepository->findByUserAndDateRange(
            $userId,
            $startDate,
            $endDate
        );
        
        return response()->json([
            'time_entries' => $entries,
            'total_hours' => $this->timeEntryRepository->calculateHoursWorked($userId, $startDate, $endDate)
        ]);
    }
}
