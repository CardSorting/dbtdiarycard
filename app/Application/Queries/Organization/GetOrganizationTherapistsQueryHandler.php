<?php

namespace App\Application\Queries\Organization;

use App\Application\Queries\QueryHandlerInterface;
use App\Domain\Repositories\Interfaces\OrganizationRepositoryInterface;
use App\Domain\Repositories\Interfaces\TherapistRepositoryInterface;
use Exception;

class GetOrganizationTherapistsQueryHandler implements QueryHandlerInterface
{
    /**
     * @var OrganizationRepositoryInterface
     */
    private OrganizationRepositoryInterface $organizationRepository;

    /**
     * @var TherapistRepositoryInterface
     */
    private TherapistRepositoryInterface $therapistRepository;

    /**
     * GetOrganizationTherapistsQueryHandler constructor.
     *
     * @param OrganizationRepositoryInterface $organizationRepository
     * @param TherapistRepositoryInterface $therapistRepository
     */
    public function __construct(
        OrganizationRepositoryInterface $organizationRepository,
        TherapistRepositoryInterface $therapistRepository
    ) {
        $this->organizationRepository = $organizationRepository;
        $this->therapistRepository = $therapistRepository;
    }

    /**
     * Handle the get organization therapists query.
     *
     * @param GetOrganizationTherapistsQuery $query
     * @return array
     * @throws Exception
     */
    public function handle($query)
    {
        $organization = $this->organizationRepository->findById($query->getOrganizationId());
        
        if (!$organization) {
            throw new Exception('Organization not found');
        }

        $therapists = $this->organizationRepository->getTherapists($organization->id);
        
        $result = [];
        
        foreach ($therapists as $therapist) {
            $therapistData = [
                'id' => $therapist->id,
                'user_id' => $therapist->user_id,
                'name' => $therapist->user->name,
                'email' => $therapist->user->email,
                'specialization' => $therapist->specialization,
                'created_at' => $therapist->created_at,
                'updated_at' => $therapist->updated_at,
            ];
            
            if ($query->shouldIncludeClients()) {
                $clients = $therapist->clients()->with('user')->get();
                $clientsData = [];
                
                foreach ($clients as $client) {
                    $clientsData[] = [
                        'id' => $client->id,
                        'user_id' => $client->user_id,
                        'name' => $client->user->name,
                        'email' => $client->user->email,
                        'created_at' => $client->created_at,
                        'updated_at' => $client->updated_at,
                        'diary_card_count' => $client->diaryCards()->count(),
                    ];
                }
                
                $therapistData['clients'] = $clientsData;
                $therapistData['client_count'] = count($clientsData);
            }
            
            $result[] = $therapistData;
        }
        
        return [
            'organization_id' => $organization->id,
            'organization_name' => $organization->name,
            'therapist_count' => count($result),
            'therapists' => $result,
        ];
    }
}
