<?php

namespace App\Application\Queries\Dashboard;

use App\Application\Queries\QueryInterface;

class GetWorthDashboardQuery implements QueryInterface
{
    public ?array $filters;
    
    /**
     * Create a new query instance.
     */
    public function __construct(?array $filters = null)
    {
        $this->filters = $filters ?? [
            'start_date' => null,
            'end_date' => null,
            'risk_level' => null,
            'metric_types' => [],
            'therapist_id' => null,
            'organization_id' => null
        ];
    }
}
