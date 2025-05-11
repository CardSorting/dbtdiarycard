<?php

namespace App\Application\Commands\Risk;

use App\Application\Commands\CommandInterface;
use App\Domain\Enums\RiskLevel;
use App\Domain\Enums\RiskType;

class UpdateRiskLevelCommand implements CommandInterface
{
    /**
     * @var string
     */
    public string $riskAssessmentId;

    /**
     * @var RiskLevel
     */
    public RiskLevel $newRiskLevel;

    /**
     * @var string
     */
    public string $reason;

    /**
     * @var string|null
     */
    public ?string $updatedById;

    /**
     * Create a new UpdateRiskLevelCommand instance.
     */
    public function __construct(
        string $riskAssessmentId,
        RiskLevel $newRiskLevel,
        string $reason,
        ?string $updatedById = null
    ) {
        $this->riskAssessmentId = $riskAssessmentId;
        $this->newRiskLevel = $newRiskLevel;
        $this->reason = $reason;
        $this->updatedById = $updatedById;
    }
}
