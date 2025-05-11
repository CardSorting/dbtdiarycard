<?php

namespace App\Application\Commands\DiaryCard;

use App\Application\Commands\CommandInterface;
use Ramsey\Uuid\Uuid;

class CreateDiaryCardCommand implements CommandInterface
{
    /**
     * @var string
     */
    private $clientId;
    
    /**
     * @var string
     */
    private $weekStartDate;
    
    /**
     * @var string|null
     */
    private $filledOutFrequency;
    
    /**
     * @var bool
     */
    private $filledOutInSession;
    
    /**
     * @var string
     */
    private $commandId;

    /**
     * CreateDiaryCardCommand constructor.
     * 
     * @param string $clientId
     * @param string $weekStartDate
     * @param string|null $filledOutFrequency
     * @param bool $filledOutInSession
     */
    public function __construct(
        string $clientId,
        string $weekStartDate,
        ?string $filledOutFrequency = null,
        bool $filledOutInSession = false
    ) {
        $this->clientId = $clientId;
        $this->weekStartDate = $weekStartDate;
        $this->filledOutFrequency = $filledOutFrequency;
        $this->filledOutInSession = $filledOutInSession;
        $this->commandId = Uuid::uuid4()->toString();
    }

    /**
     * Get the client ID.
     * 
     * @return string
     */
    public function getClientId(): string
    {
        return $this->clientId;
    }

    /**
     * Get the week start date.
     * 
     * @return string
     */
    public function getWeekStartDate(): string
    {
        return $this->weekStartDate;
    }

    /**
     * Get the filled out frequency.
     * 
     * @return string|null
     */
    public function getFilledOutFrequency(): ?string
    {
        return $this->filledOutFrequency;
    }

    /**
     * Get whether the diary card was filled out in session.
     * 
     * @return bool
     */
    public function isFilledOutInSession(): bool
    {
        return $this->filledOutInSession;
    }

    /**
     * @inheritdoc
     */
    public function getCommandId(): string
    {
        return $this->commandId;
    }
}
