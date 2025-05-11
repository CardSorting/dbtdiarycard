<?php

namespace App\Domain\Entities;

use App\Domain\Enums\GenderRestriction;
use App\Domain\ValueObjects\ClassTime;
use App\Domain\ValueObjects\RecurrenceConfig;
use DateTime;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassSchedule extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'location',
        'start_time',
        'end_time',
        'gender_restriction',
        'recurrence_pattern',
        'recurrence_config',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'gender_restriction' => GenderRestriction::class,
        'recurrence_config' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get the class instances for this schedule.
     */
    public function classInstances(): HasMany
    {
        return $this->hasMany(ClassInstance::class);
    }

    /**
     * Create a ClassTime value object from this entity's attributes.
     */
    public function getClassTime(): ClassTime
    {
        return new ClassTime($this->start_time, $this->end_time);
    }

    /**
     * Create a RecurrenceConfig value object from this entity's attributes.
     */
    public function getRecurrenceConfig(): RecurrenceConfig
    {
        return new RecurrenceConfig(
            \App\Domain\Enums\RecurrencePattern::from($this->recurrence_pattern),
            $this->recurrence_config
        );
    }

    /**
     * Generate class instances for this schedule between the given dates.
     *
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @return array Array of ClassInstance entities (not yet persisted)
     */
    public function generateInstances(DateTime $startDate, DateTime $endDate): array
    {
        $recurrenceConfig = $this->getRecurrenceConfig();
        $classTime = $this->getClassTime();
        
        // Calculate how many days we're spanning
        $daysDiff = $startDate->diff($endDate)->days;
        
        // Get occurrences
        $occurrences = $recurrenceConfig->getNextOccurrences($startDate, $daysDiff * 2); // Get more than enough occurrences
        
        $instances = [];
        
        foreach ($occurrences as $date) {
            // Skip dates beyond our end date
            if ($date > $endDate) {
                continue;
            }
            
            // Create a DateTime for the start time on this date
            $instanceStartTime = clone $date;
            $instanceStartTime->setTime(
                (int) $this->start_time->format('H'),
                (int) $this->start_time->format('i'),
                (int) $this->start_time->format('s')
            );
            
            // Create a DateTime for the end time on this date
            $instanceEndTime = clone $date;
            $instanceEndTime->setTime(
                (int) $this->end_time->format('H'),
                (int) $this->end_time->format('i'),
                (int) $this->end_time->format('s')
            );
            
            // Create the class instance (but don't persist it yet)
            $instance = new ClassInstance([
                'class_schedule_id' => $this->id,
                'name' => $this->name,
                'description' => $this->description,
                'location' => $this->location,
                'gender_restriction' => $this->gender_restriction,
                'start_time' => $instanceStartTime,
                'end_time' => $instanceEndTime,
                'is_canceled' => false,
            ]);
            
            $instances[] = $instance;
        }
        
        return $instances;
    }

    /**
     * Check if a client can attend classes with this schedule based on gender restrictions.
     *
     * @param Client $client
     * @return bool
     */
    public function canAttend(Client $client): bool
    {
        // If gender restriction is 'All', any client can attend
        if ($this->gender_restriction === GenderRestriction::All) {
            return true;
        }
        
        // Clients can only attend classes for their gender
        return (string) $this->gender_restriction === strtolower($client->gender);
    }

    /**
     * Get the formatted time range for this class schedule.
     *
     * @param string $format
     * @return string
     */
    public function getFormattedTimeRange(string $format = 'g:i A'): string
    {
        return $this->getClassTime()->formatTimeRange($format);
    }

    /**
     * Get the duration of this class in minutes.
     *
     * @return int
     */
    public function getDurationInMinutes(): int
    {
        return $this->getClassTime()->durationInMinutes();
    }
}
