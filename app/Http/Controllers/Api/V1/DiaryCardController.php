<?php

namespace App\Http\Controllers\Api\V1;

use App\Application\Commands\CommandBusInterface;
use App\Application\Commands\DiaryCard\CreateDiaryCardCommand;
use App\Application\Queries\DiaryCard\GetDiaryCardQuery;
use App\Application\Queries\QueryBusInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DiaryCardController extends Controller
{
    /**
     * @var CommandBusInterface
     */
    private $commandBus;

    /**
     * @var QueryBusInterface
     */
    private $queryBus;

    /**
     * DiaryCardController constructor.
     * 
     * @param CommandBusInterface $commandBus
     * @param QueryBusInterface $queryBus
     */
    public function __construct(CommandBusInterface $commandBus, QueryBusInterface $queryBus)
    {
        $this->commandBus = $commandBus;
        $this->queryBus = $queryBus;
    }

    /**
     * Display a listing of the resource.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        // Validate request
        $request->validate([
            'client_id' => 'required|string|uuid',
        ]);

        // Get all diary cards for a client
        // This would typically use a different query handler, but for simplicity we're just using the repository directly here
        $diaryCards = app()->make('App\Domain\Repositories\Interfaces\DiaryCardRepositoryInterface')
            ->findByClientId($request->input('client_id'));

        return response()->json($diaryCards);
    }

    /**
     * Store a newly created resource in storage.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // Validate request
        $request->validate([
            'client_id' => 'required|string|uuid',
            'week_start_date' => 'required|date',
            'filled_out_frequency' => 'nullable|string|in:daily,2-3_times,once',
            'filled_out_in_session' => 'nullable|boolean',
        ]);

        // Create command
        $command = new CreateDiaryCardCommand(
            $request->input('client_id'),
            $request->input('week_start_date'),
            $request->input('filled_out_frequency'),
            $request->input('filled_out_in_session', false)
        );

        // Dispatch command
        $diaryCard = $this->commandBus->dispatch($command);

        return response()->json($diaryCard, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     * 
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        // Create query
        $query = new GetDiaryCardQuery($id);

        // Dispatch query
        $diaryCard = $this->queryBus->dispatch($query);

        if (!$diaryCard) {
            return response()->json(['message' => 'Diary card not found'], Response::HTTP_NOT_FOUND);
        }

        return response()->json($diaryCard);
    }

    /**
     * Get a diary card by client and week.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getByClientAndWeek(Request $request): JsonResponse
    {
        // Validate request
        $request->validate([
            'client_id' => 'required|string|uuid',
            'week_start_date' => 'required|date',
        ]);

        // Create query
        $query = new GetDiaryCardQuery(
            null,
            $request->input('client_id'),
            $request->input('week_start_date')
        );

        // Dispatch query
        $diaryCard = $this->queryBus->dispatch($query);

        if (!$diaryCard) {
            return response()->json(['message' => 'Diary card not found'], Response::HTTP_NOT_FOUND);
        }

        return response()->json($diaryCard);
    }
}
