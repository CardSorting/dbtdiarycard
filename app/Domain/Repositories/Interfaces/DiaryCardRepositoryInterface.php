<?php

namespace App\Domain\Repositories\Interfaces;

use App\Domain\Entities\Client;
use App\Domain\Entities\DiaryCard;
use App\Domain\Enums\DayOfWeek;

interface DiaryCardRepositoryInterface extends RepositoryInterface
{
    /**
     * Count diary cards by case manager ID.
     *
     * @param int $caseManagerId
     * @return int
     */
    public function countByCaseManager(int $caseManagerId): int;
    
    /**
     * Get diary card completion rate by case manager ID.
     *
     * @param int $caseManagerId
     * @return float
     */
    public function getCompletionRateByCaseManager(int $caseManagerId): float;
    
    /**
     * Find diary cards by a case manager ID.
     *
     * @param int $caseManagerId
     * @param array $orderBy
     * @param int|null $limit
     * @return mixed
     */
    public function findByCaseManager(int $caseManagerId, array $orderBy = [], int $limit = null);
    
    /**
     * Get completion rate by client for a case manager.
     *
     * @param int $caseManagerId
     * @return array
     */
    public function getCompletionRateByClientForCaseManager(int $caseManagerId): array;
    
    /**
     * Get weekly completion trend by case manager.
     *
     * @param int $caseManagerId
     * @param int $weeks
     * @return array
     */
    public function getWeeklyCompletionTrendByCaseManager(int $caseManagerId, int $weeks): array;
    
    /**
     * Get completion rate by client stage for a case manager.
     *
     * @param int $caseManagerId
     * @return array
     */
    public function getCompletionRateByClientStageByCaseManager(int $caseManagerId): array;
    
    /**
     * Get compliance alerts by case manager.
     *
     * @param int $caseManagerId
     * @return array
     */
    public function getComplianceAlertsByCaseManager(int $caseManagerId): array;
    
    /**
     * Find a diary card by client id and week start date.
     *
     * @param string $clientId
     * @param string $weekStartDate
     * @return DiaryCard|null
     */
    public function findByClientAndWeek(string $clientId, string $weekStartDate): ?DiaryCard;

    /**
     * Find all diary cards for a client.
     *
     * @param string $clientId
     * @return mixed
     */
    public function findByClientId(string $clientId);

    /**
     * Create a new diary card for a client.
     *
     * @param Client $client
     * @param array $data
     * @return DiaryCard
     */
    public function createForClient(Client $client, array $data): DiaryCard;

    /**
     * Find a diary card with all its related entities.
     *
     * @param string $id
     * @return DiaryCard|null
     */
    public function findWithAllRelations(string $id): ?DiaryCard;

    /**
     * Find a diary card with daily entries only.
     *
     * @param string $id
     * @return DiaryCard|null
     */
    public function findWithDailyEntries(string $id): ?DiaryCard;

    /**
     * Get diary cards with high risk indicators (high urges, self-harm actions, etc.).
     *
     * @return mixed
     */
    public function findHighRiskCards();

    /**
     * Get trends for a client over multiple diary cards.
     *
     * @param string $clientId
     * @param int $limit
     * @return mixed
     */
    public function getClientTrends(string $clientId, int $limit = 4);
}
