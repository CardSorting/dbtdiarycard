<?php

namespace App\Application\Queries\DiaryCard;

use App\Application\Queries\QueryInterface;
use Ramsey\Uuid\Uuid;

class GetDiaryCardQuery implements QueryInterface
{
    /**
     * @var string|null
     */
    private $diaryCardId;
    
    /**
     * @var string|null
     */
    private $clientId;
    
    /**
     * @var string|null
     */
    private $weekStartDate;
    
    /**
     * @var string
     */
    private $queryId;

    /**
     * GetDiaryCardQuery constructor.
     * 
     * You can either query by diary card ID directly, or by client ID and week start date.
     * 
     * @param string|null $diaryCardId
     * @param string|null $clientId
     * @param string|null $weekStartDate
     */
    public function __construct(
        ?string $diaryCardId = null,
        ?string $clientId = null,
        ?string $weekStartDate = null
    ) {
        $this->diaryCardId = $diaryCardId;
        $this->clientId = $clientId;
        $this->weekStartDate = $weekStartDate;
        $this->queryId = Uuid::uuid4()->toString();
        
        // Ensure we have either a diary card ID or both client ID and week start date
        if (!$diaryCardId && (!$clientId || !$weekStartDate)) {
            throw new \InvalidArgumentException(
                'Either diaryCardId or both clientId and weekStartDate must be provided'
            );
        }
    }

    /**
     * Get the diary card ID.
     * 
     * @return string|null
     */
    public function getDiaryCardId(): ?string
    {
        return $this->diaryCardId;
    }

    /**
     * Get the client ID.
     * 
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->clientId;
    }

    /**
     * Get the week start date.
     * 
     * @return string|null
     */
    public function getWeekStartDate(): ?string
    {
        return $this->weekStartDate;
    }

    /**
     * Check if this query is by diary card ID.
     * 
     * @return bool
     */
    public function isByDiaryCardId(): bool
    {
        return $this->diaryCardId !== null;
    }

    /**
     * Check if this query is by client ID and week start date.
     * 
     * @return bool
     */
    public function isByClientAndWeek(): bool
    {
        return $this->clientId !== null && $this->weekStartDate !== null;
    }

    /**
     * @inheritdoc
     */
    public function getQueryId(): string
    {
        return $this->queryId;
    }
}
