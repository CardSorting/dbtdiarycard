<?php

namespace App\Application\Commands\Milestone;

use App\Application\Commands\CommandInterface;
use App\Domain\Enums\MilestoneType;
use Carbon\Carbon;

class CreateMilestoneCommand implements CommandInterface
{
    private string $clientId;
    private string $milestoneType;
    private ?string $progressAnalysisId;
    private ?string $description;
    private ?string $achievedDate;
    private bool $isSignificant;
    private ?string $verifiedById;
    private ?array $supportingEvidence;
    
    /**
     * Create a new command instance.
     */
    public function __construct(
        string $clientId,
        string $milestoneType,
        ?string $progressAnalysisId = null,
        ?string $description = null,
        ?string $achievedDate = null,
        bool $isSignificant = false,
        ?string $verifiedById = null,
        ?array $supportingEvidence = null
    ) {
        $this->clientId = $clientId;
        $this->milestoneType = $milestoneType;
        $this->progressAnalysisId = $progressAnalysisId;
        $this->description = $description;
        $this->achievedDate = $achievedDate;
        $this->isSignificant = $isSignificant;
        $this->verifiedById = $verifiedById;
        $this->supportingEvidence = $supportingEvidence;
    }
    
    /**
     * Get the client ID.
     */
    public function getClientId(): string
    {
        return $this->clientId;
    }
    
    /**
     * Get the milestone type.
     */
    public function getMilestoneType(): MilestoneType
    {
        return MilestoneType::from($this->milestoneType);
    }
    
    /**
     * Get the progress analysis ID.
     */
    public function getProgressAnalysisId(): ?string
    {
        return $this->progressAnalysisId;
    }
    
    /**
     * Get the description.
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }
    
    /**
     * Get the achieved date.
     */
    public function getAchievedDate(): Carbon
    {
        return $this->achievedDate ? new Carbon($this->achievedDate) : now();
    }
    
    /**
     * Check if this is a significant milestone.
     */
    public function isSignificant(): bool
    {
        return $this->isSignificant;
    }
    
    /**
     * Get the verified by ID.
     */
    public function getVerifiedById(): ?string
    {
        return $this->verifiedById;
    }
    
    /**
     * Get the supporting evidence.
     */
    public function getSupportingEvidence(): ?array
    {
        return $this->supportingEvidence;
    }
}
