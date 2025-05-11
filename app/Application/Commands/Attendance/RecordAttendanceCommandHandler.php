<?php

namespace App\Application\Commands\Attendance;

use App\Application\Commands\CommandHandlerInterface;
use App\Application\DTOs\Attendance\AttendanceRecordDto;
use App\Domain\Entities\User;
use App\Domain\Repositories\Interfaces\ClassInstanceRepositoryInterface;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;
use App\Domain\Repositories\Interfaces\UserRepositoryInterface;
use App\Domain\Services\AttendanceServiceInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class RecordAttendanceCommandHandler implements CommandHandlerInterface
{
    private ClientRepositoryInterface $clientRepository;
    private ClassInstanceRepositoryInterface $classInstanceRepository;
    private UserRepositoryInterface $userRepository;
    private AttendanceServiceInterface $attendanceService;
    
    /**
     * Create a new RecordAttendanceCommandHandler instance.
     *
     * @param ClientRepositoryInterface $clientRepository
     * @param ClassInstanceRepositoryInterface $classInstanceRepository
     * @param UserRepositoryInterface $userRepository
     * @param AttendanceServiceInterface $attendanceService
     */
    public function __construct(
        ClientRepositoryInterface $clientRepository,
        ClassInstanceRepositoryInterface $classInstanceRepository,
        UserRepositoryInterface $userRepository,
        AttendanceServiceInterface $attendanceService
    ) {
        $this->clientRepository = $clientRepository;
        $this->classInstanceRepository = $classInstanceRepository;
        $this->userRepository = $userRepository;
        $this->attendanceService = $attendanceService;
    }
    
    /**
     * Handle the command.
     *
     * @param RecordAttendanceCommand $command
     * @return AttendanceRecordDto
     * @throws ModelNotFoundException If any required entity is not found
     * @throws \InvalidArgumentException If the client is not eligible to attend the class
     */
    public function handle(RecordAttendanceCommand $command): AttendanceRecordDto
    {
        // Fetch the required entities
        $client = $this->clientRepository->findById($command->clientId);
        if (!$client) {
            throw new ModelNotFoundException("Client with ID {$command->clientId} not found");
        }
        
        $classInstance = $this->classInstanceRepository->findById($command->classInstanceId);
        if (!$classInstance) {
            throw new ModelNotFoundException("Class instance with ID {$command->classInstanceId} not found");
        }
        
        $recordedBy = $this->userRepository->findById($command->recordedById);
        if (!$recordedBy) {
            throw new ModelNotFoundException("User with ID {$command->recordedById} not found");
        }
        
        // Verify client is eligible to attend this class
        if (!$this->attendanceService->isClientEligibleForClass($client, $classInstance)) {
            throw new \InvalidArgumentException("Client is not eligible to attend this class");
        }
        
        // Check if client has already been marked as attending
        if ($this->attendanceService->hasClientAttendedClass($client, $classInstance)) {
            throw new \InvalidArgumentException("Client has already been marked as attending this class");
        }
        
        // Record the attendance
        $attendanceRecord = $this->attendanceService->recordAttendance(
            $client,
            $classInstance,
            $recordedBy,
            ['notes' => $command->notes]
        );
        
        // Return the DTO
        return AttendanceRecordDto::fromEntity($attendanceRecord);
    }
}
