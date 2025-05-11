<?php

namespace App\Application\Commands\ProgressAnalysis;

use App\Application\Commands\CommandInterface;
use Carbon\Carbon;

class GenerateProgressAnalysisCommand implements CommandInterface
{
    private string $clientId;
    private ?Carbon $startDate;
    private ?Carbon $endDate;
    
    /**
     * Create a new command instance.
     */
    public function __construct(
        string $clientId, 
        ?string $startDate = null, 
        ?string $endDate = null
    ) {
        $this->clientId = $clientId;
        $this->startDate = $startDate ? new Carbon($startDate) : null;
        $this->endDate = $endDate ? new Carbon($endDate) : null;
    }
    
    /**
     * Get the client ID.
     */
    public function getClientId(): string
    {
        return $this->clientId;
    }
    
    /**
     * Get the start date for the analysis period.
     */
    public function getStartDate(): ?Carbon
    {
        return $this->startDate;
    }
    
    /**
     * Get the end date for the analysis period.
     */
    public function getEndDate(): ?Carbon
    {
        return $this->endDate;
    }
}
