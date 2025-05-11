<?php

namespace App\Application\Queries\ClassInstance;

use App\Application\Queries\QueryInterface;
use DateTime;

class GetClassesByGenderQuery implements QueryInterface
{
    public string $gender;
    public ?DateTime $startDate;
    public ?DateTime $endDate;
    public bool $residentialOnly;
    public bool $includeCompleted;
    
    /**
     * Create a new GetClassesByGenderQuery instance.
     *
     * @param string $gender The gender to filter by (male, female)
     * @param DateTime|null $startDate Start date for the date range
     * @param DateTime|null $endDate End date for the date range
     * @param bool $residentialOnly Whether to include only classes for residential clients
     * @param bool $includeCompleted Whether to include completed classes
     */
    public function __construct(
        string $gender,
        ?DateTime $startDate = null,
        ?DateTime $endDate = null,
        bool $residentialOnly = true,
        bool $includeCompleted = false
    ) {
        $this->gender = strtolower($gender);
        $this->startDate = $startDate ?? new DateTime();
        $this->endDate = $endDate ?? (clone $this->startDate)->modify('+7 days');
        $this->residentialOnly = $residentialOnly;
        $this->includeCompleted = $includeCompleted;
        
        $this->validate();
    }
    
    /**
     * Validate the query.
     */
    private function validate(): void
    {
        if (!in_array($this->gender, ['male', 'female'])) {
            throw new \InvalidArgumentException('Gender must be either male or female');
        }
        
        if ($this->startDate > $this->endDate) {
            throw new \InvalidArgumentException('Start date must be before end date');
        }
    }
}
