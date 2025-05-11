<?php

namespace App\Application\Queries\DiaryCard;

use App\Application\Queries\QueryHandlerInterface;
use App\Application\Queries\QueryInterface;
use App\Domain\Entities\DiaryCard;
use App\Domain\Repositories\Interfaces\DiaryCardRepositoryInterface;
use InvalidArgumentException;

class GetDiaryCardQueryHandler implements QueryHandlerInterface
{
    /**
     * @var DiaryCardRepositoryInterface
     */
    private $diaryCardRepository;

    /**
     * GetDiaryCardQueryHandler constructor.
     * 
     * @param DiaryCardRepositoryInterface $diaryCardRepository
     */
    public function __construct(DiaryCardRepositoryInterface $diaryCardRepository)
    {
        $this->diaryCardRepository = $diaryCardRepository;
    }

    /**
     * @inheritdoc
     */
    public function handle(QueryInterface $query): ?DiaryCard
    {
        if (!$query instanceof GetDiaryCardQuery) {
            throw new InvalidArgumentException(sprintf(
                'Query handler %s can only handle queries of type %s',
                static::class,
                GetDiaryCardQuery::class
            ));
        }

        if ($query->isByDiaryCardId()) {
            // Find by diary card ID with all relations loaded
            return $this->diaryCardRepository->findWithAllRelations($query->getDiaryCardId());
        }

        if ($query->isByClientAndWeek()) {
            // Find by client ID and week start date
            return $this->diaryCardRepository->findByClientAndWeek(
                $query->getClientId(),
                $query->getWeekStartDate()
            );
        }

        // Should never reach here due to validation in the query constructor
        throw new InvalidArgumentException('Invalid query parameters');
    }
}
