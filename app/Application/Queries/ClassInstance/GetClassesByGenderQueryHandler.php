<?php

namespace App\Application\Queries\ClassInstance;

use App\Application\DTOs\ClassInstance\ClassInstanceDto;
use App\Application\Queries\QueryHandlerInterface;
use App\Domain\Enums\GenderRestriction;
use App\Domain\Repositories\Interfaces\ClassInstanceRepositoryInterface;

class GetClassesByGenderQueryHandler implements QueryHandlerInterface
{
    private ClassInstanceRepositoryInterface $classInstanceRepository;
    
    /**
     * Create a new GetClassesByGenderQueryHandler instance.
     *
     * @param ClassInstanceRepositoryInterface $classInstanceRepository
     */
    public function __construct(ClassInstanceRepositoryInterface $classInstanceRepository)
    {
        $this->classInstanceRepository = $classInstanceRepository;
    }
    
    /**
     * Handle the query.
     *
     * @param GetClassesByGenderQuery $query
     * @return array Array of ClassInstanceDto
     */
    public function handle(GetClassesByGenderQuery $query): array
    {
        // Set up criteria for filtering
        $criteria = [
            'is_canceled' => false,
        ];
        
        // Handle gender restriction
        // We need to get both specific gender classes and 'all gender' classes
        if ($query->gender === 'male') {
            $criteria['gender_restriction'] = [GenderRestriction::Male->value, GenderRestriction::All->value];
        } else {
            $criteria['gender_restriction'] = [GenderRestriction::Female->value, GenderRestriction::All->value];
        }
        
        // Find class instances in the date range that match the criteria
        $classInstances = $this->classInstanceRepository->findByDateRange(
            $query->startDate,
            $query->endDate,
            $criteria
        );
        
        // If we're not including completed classes, filter them out
        if (!$query->includeCompleted) {
            $now = new \DateTime();
            $classInstances = $classInstances->filter(function ($instance) use ($now) {
                return $instance->end_time > $now;
            });
        }
        
        // Convert all results to DTOs
        return ClassInstanceDto::fromEntities($classInstances);
    }
}
