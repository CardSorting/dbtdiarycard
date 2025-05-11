<?php

namespace App\Application\Commands\Attendance;

use App\Application\Commands\CommandInterface;
use App\Domain\Enums\ActivityType;

class RecordAttendanceCommand implements CommandInterface
{
    public string $clientId;
    public string $classInstanceId;
    public string $recordedById;
    public ?string $notes;
    
    /**
     * Create a new RecordAttendanceCommand instance.
     *
     * @param string $clientId The ID of the client attending
     * @param string $classInstanceId The ID of the class instance being attended
     * @param string $recordedById The ID of the user recording the attendance
     * @param string|null $notes Optional notes about the attendance
     */
    public function __construct(
        string $clientId,
        string $classInstanceId,
        string $recordedById,
        ?string $notes = null
    ) {
        $this->clientId = $clientId;
        $this->classInstanceId = $classInstanceId;
        $this->recordedById = $recordedById;
        $this->notes = $notes;
        
        $this->validate();
    }
    
    /**
     * Validate the command data.
     */
    private function validate(): void
    {
        if (empty($this->clientId)) {
            throw new \InvalidArgumentException('Client ID is required');
        }
        
        if (empty($this->classInstanceId)) {
            throw new \InvalidArgumentException('Class instance ID is required');
        }
        
        if (empty($this->recordedById)) {
            throw new \InvalidArgumentException('Recorded by ID is required');
        }
    }
}
