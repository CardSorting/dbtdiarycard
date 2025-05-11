<?php

namespace App\Application\Queries\ProgressAnalysis;

use App\Application\Queries\QueryInterface;
use Carbon\Carbon;

class GetClientProgressAnalysesQuery implements QueryInterface
{
    private string $clientId;
    private ?Carbon $startDate;
    private ?Carbon $endDate;
    private ?int $limit;
    
    /**
     * Create a new query instance.
     */
    public function __construct(
        string $clientId, 
        ?string $startDate = null, 
        ?string $endDate = null, 
        ?int $limit = null
    ) {
        $this->clientId = $clientId;
        $this->startDate = $startDate ? new Carbon($startDate) : null;
        $this->endDate = $endDate ? new Carbon($endDate) : null;
        $this->limit = $limit;
    }
    
    /**
     * Get the client ID.
     */
    public function getClientId(): string
    {
        return $this->clientId;
    }
    
    /**
     * Get the start date.
     */
    public function getStartDate(): ?Carbon
    {
        return $this->startDate;
    }
    
    /**
     * Get the end date.
     */
    public function getEndDate(): ?Carbon
    {
        return $this->endDate;
    }
    
    /**
     * Get the result limit.
     */
    public function getLimit(): ?int
    {
        return $this->limit;
    }
}
