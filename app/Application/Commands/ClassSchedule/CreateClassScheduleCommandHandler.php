<?php

namespace App\Application\Commands\ClassSchedule;

use App\Application\Commands\CommandHandlerInterface;
use App\Application\DTOs\ClassSchedule\ClassScheduleDto;
use App\Domain\Services\ClassSchedulingServiceInterface;
use DateTime;

class CreateClassScheduleCommandHandler implements CommandHandlerInterface
{
    private ClassSchedulingServiceInterface $classSchedulingService;
    
    /**
     * Create a new CreateClassScheduleCommandHandler instance.
     *
     * @param ClassSchedulingServiceInterface $classSchedulingService
     */
    public function __construct(ClassSchedulingServiceInterface $classSchedulingService)
    {
        $this->classSchedulingService = $classSchedulingService;
    }
    
    /**
     * Handle the command.
     *
     * @param CreateClassScheduleCommand $command
     * @return ClassScheduleDto
     */
    public function handle(CreateClassScheduleCommand $command): ClassScheduleDto
    {
        // Create the class schedule
        $classSchedule = $this->classSchedulingService->createClassSchedule([
            'name' => $command->name,
            'description' => $command->description,
            'location' => $command->location,
            'start_time' => $command->startTime,
            'end_time' => $command->endTime,
            'gender_restriction' => $command->genderRestriction,
            'recurrence_pattern' => $command->recurrencePattern,
            'recurrence_config' => $command->recurrenceConfig,
            'is_active' => $command->isActive,
        ]);
        
        // Generate instances if a date is provided
        if ($command->generateInstancesUntil !== null) {
            $now = new DateTime();
            $this->classSchedulingService->generateClassInstances(
                $classSchedule,
                $now,
                $command->generateInstancesUntil
            );
        }
        
        // Return the DTO
        return ClassScheduleDto::fromEntity($classSchedule);
    }
}
