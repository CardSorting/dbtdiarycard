<?php

namespace App\Http\Controllers\Api\V1;

use App\Application\Commands\CommandBusInterface;
use App\Application\Commands\Organization\AssignTherapistToOrganizationCommand;
use App\Application\Commands\Organization\CreateOrganizationAdminCommand;
use App\Application\Commands\Organization\CreateOrganizationCommand;
use App\Application\Queries\Organization\GetOrganizationQuery;
use App\Application\Queries\QueryBusInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    /**
     * @var CommandBusInterface
     */
    private CommandBusInterface $commandBus;

    /**
     * @var QueryBusInterface
     */
    private QueryBusInterface $queryBus;

    /**
     * OrganizationController constructor.
     *
     * @param CommandBusInterface $commandBus
     * @param QueryBusInterface $queryBus
     */
    public function __construct(
        CommandBusInterface $commandBus,
        QueryBusInterface $queryBus
    ) {
        $this->commandBus = $commandBus;
        $this->queryBus = $queryBus;
    }

    /**
     * Get therapists with their clients for an organization.
     *
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    public function getTherapists(string $id, Request $request): JsonResponse
    {
        $includeClients = $request->query('include_clients', true);
        
        $query = new GetOrganizationTherapistsQuery(
            $id,
            filter_var($includeClients, FILTER_VALIDATE_BOOLEAN)
        );
        
        $result = $this->queryBus->dispatch($query);

        return response()->json([
            'data' => $result
        ]);
    }

    /**
     * Get all clients for an organization.
     *
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    public function getClients(string $id, Request $request): JsonResponse
    {
        $includeDiaryCards = $request->query('include_diary_cards', false);
        
        $query = new GetOrganizationClientsQuery(
            $id,
            filter_var($includeDiaryCards, FILTER_VALIDATE_BOOLEAN)
        );
        
        $result = $this->queryBus->dispatch($query);

        return response()->json([
            'data' => $result
        ]);
    }

    /**
     * Create a new organization.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
            'address' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        $command = new CreateOrganizationCommand(
            $request->input('name'),
            $request->input('contact_email'),
            $request->input('address'),
            $request->input('contact_phone'),
            $request->input('status', 'active')
        );

        $organizationId = $this->commandBus->dispatch($command);

        return response()->json([
            'message' => 'Organization created successfully',
            'data' => [
                'id' => $organizationId
            ]
        ], 201);
    }

    /**
     * Get organization details.
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $query = new GetOrganizationQuery($id);
        
        $organization = $this->queryBus->dispatch($query);

        return response()->json([
            'data' => $organization
        ]);
    }

    /**
     * Create an organization admin.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function createAdmin(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'organization_id' => 'required|string|exists:organizations,id',
            'permissions' => 'nullable|array',
        ]);

        $command = new CreateOrganizationAdminCommand(
            $request->input('user_id'),
            $request->input('organization_id'),
            $request->input('permissions')
        );

        $adminId = $this->commandBus->dispatch($command);

        return response()->json([
            'message' => 'Organization admin created successfully',
            'data' => [
                'id' => $adminId
            ]
        ], 201);
    }

    /**
     * Assign a therapist to an organization.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function assignTherapist(Request $request): JsonResponse
    {
        $request->validate([
            'therapist_id' => 'required|string|exists:therapists,id',
            'organization_id' => 'required|string|exists:organizations,id',
        ]);

        $command = new AssignTherapistToOrganizationCommand(
            $request->input('therapist_id'),
            $request->input('organization_id')
        );

        $result = $this->commandBus->dispatch($command);

        return response()->json([
            'message' => 'Therapist assigned to organization successfully',
            'data' => [
                'success' => $result
            ]
        ]);
    }
}
