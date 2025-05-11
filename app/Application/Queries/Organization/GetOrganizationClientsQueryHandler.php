<?php

namespace App\Application\Queries\Organization;

use App\Application\Queries\QueryHandlerInterface;
use App\Domain\Repositories\Interfaces\OrganizationRepositoryInterface;
use Exception;

class GetOrganizationClientsQueryHandler implements QueryHandlerInterface
{
    /**
     * @var OrganizationRepositoryInterface
     */
    private OrganizationRepositoryInterface $organizationRepository;

    /**
     * GetOrganizationClientsQueryHandler constructor.
     *
     * @param OrganizationRepositoryInterface $organizationRepository
     */
    public function __construct(OrganizationRepositoryInterface $organizationRepository)
    {
        $this->organizationRepository = $organizationRepository;
    }

    /**
     * Handle the get organization clients query.
     *
     * @param GetOrganizationClientsQuery $query
     * @return array
     * @throws Exception
     */
    public function handle($query)
    {
        $organization = $this->organizationRepository->findById($query->getOrganizationId());
        
        if (!$organization) {
            throw new Exception('Organization not found');
        }

        $clients = $this->organizationRepository->getClients($organization->id);
        
        $result = [];
        
        foreach ($clients as $client) {
            $clientData = [
                'id' => $client->id,
                'user_id' => $client->user_id,
                'name' => $client->user->name,
                'email' => $client->user->email,
                'therapist_id' => $client->therapist_id,
                'therapist_name' => $client->therapist->user->name,
                'created_at' => $client->created_at,
                'updated_at' => $client->updated_at,
            ];
            
            if ($query->shouldIncludeDiaryCards()) {
                $diaryCards = $client->diaryCards()->orderBy('week_start_date', 'desc')->get();
                $diaryCardsData = [];
                
                foreach ($diaryCards as $diaryCard) {
                    $diaryCardsData[] = [
                        'id' => $diaryCard->id,
                        'week_start_date' => $diaryCard->week_start_date,
                        'week_end_date' => $diaryCard->week_end_date,
                        'daily_entries_count' => $diaryCard->dailyEntries()->count(),
                        'created_at' => $diaryCard->created_at,
                        'updated_at' => $diaryCard->updated_at,
                    ];
                }
                
                $clientData['diary_cards'] = $diaryCardsData;
                $clientData['diary_card_count'] = count($diaryCardsData);
                $clientData['latest_diary_card_date'] = count($diaryCardsData) > 0 ? $diaryCardsData[0]['week_start_date'] : null;
            } else {
                $clientData['diary_card_count'] = $client->diaryCards()->count();
                $latestDiaryCard = $client->diaryCards()->orderBy('week_start_date', 'desc')->first();
                $clientData['latest_diary_card_date'] = $latestDiaryCard ? $latestDiaryCard->week_start_date : null;
            }
            
            $result[] = $clientData;
        }
        
        return [
            'organization_id' => $organization->id,
            'organization_name' => $organization->name,
            'client_count' => count($result),
            'clients' => $result,
        ];
    }
}
