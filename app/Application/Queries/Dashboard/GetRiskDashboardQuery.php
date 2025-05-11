<?php

namespace App\Application\Queries\Dashboard;

use App\Application\Queries\QueryInterface;

class GetRiskDashboardQuery implements QueryInterface
{
    /**
     * @var string|null
     */
    public ?string $organizationId;
    
    /**
     * @var string|null
     */
    public ?string $therapistId;
    
    /**
     * @var string|null
     */
    public ?string $riskType;
    
    /**
     * @var string|null
     */
    public ?string $riskLevel;
    
    /**
     * @var string|null
     */
    public ?string $startDate;
    
    /**
     * @var string|null
     */
    public ?string $endDate;
    
    /**
     * @var bool
     */
    public bool $activeOnly;

    /**
     * Create a new GetRiskDashboardQuery instance.
     */
    public function __construct(
        ?string $organizationId = null,
        ?string $therapistId = null,
        ?string $riskType = null,
        ?string $riskLevel = null,
        ?string $startDate = null,
        ?string $endDate = null,
        bool $activeOnly = true
    ) {
        $this->organizationId = $organizationId;
        $this->therapistId = $therapistId;
        $this->riskType = $riskType;
        $this->riskLevel = $riskLevel;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->activeOnly = $activeOnly;
    }
}
