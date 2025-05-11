<?php

namespace App\Infrastructure\Services\Dashboard;

use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;
use App\Domain\Repositories\Interfaces\DiaryCardRepositoryInterface;
use App\Domain\Services\Interfaces\PermissionServiceInterface;

class ClientDashboardService extends AbstractDashboardService
{
    /**
     * @var DiaryCardRepositoryInterface
     */
    private $diaryCardRepository;
    
    /**
     * ClientDashboardService constructor.
     */
    public function __construct(
        PermissionServiceInterface $permissionService,
        DiaryCardRepositoryInterface $diaryCardRepository
    ) {
        parent::__construct($permissionService);
        $this->diaryCardRepository = $diaryCardRepository;
    }
    
    /**
     * Get dashboard data for a client user.
     */
    public function getDashboardData(User $user): array
    {
        if (!$user->client) {
            return [
                'error' => 'User does not have a client profile',
            ];
        }
        
        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
                'therapist' => $user->client->therapist ? [
                    'id' => $user->client->therapist->id,
                    'name' => $user->client->therapist->user->name,
                ] : null,
                'stage' => $user->client->stage ? $user->client->stage->value : null,
            ],
            'diaryCardSummary' => $this->getDiaryCardSummary($user),
            'weeklyProgress' => $this->getWeeklyProgress($user),
            'emotionTrends' => $this->getEmotionTrends($user),
            'skillUsage' => $this->getSkillUsage($user),
            'targetBehaviors' => $this->getTargetBehaviors($user),
            'upcomingActions' => $this->getUpcomingActions($user),
            'permissions' => $this->permissionService->getUserPermissions($user),
        ];
    }
    
    /**
     * Get the role supported by this dashboard service.
     */
    protected function getSupportedRole(): UserRole
    {
        return UserRole::Client;
    }
    
    /**
     * Get diary card summary for the client.
     */
    private function getDiaryCardSummary(User $user): array
    {
        $client = $user->client;
        
        return [
            'totalDiaryCards' => $this->diaryCardRepository->countByClient($client->id),
            'completionRate' => $this->diaryCardRepository->getCompletionRateByClient($client->id),
            'currentDiaryCard' => $this->diaryCardRepository->findCurrentByClient($client->id),
            'streakDays' => $this->diaryCardRepository->getCompletionStreak($client->id),
        ];
    }
    
    /**
     * Get weekly progress for the client.
     */
    private function getWeeklyProgress(User $user): array
    {
        $client = $user->client;
        
        return [
            'weeklySummary' => [], // Placeholder for actual weekly summary
            'completedDaysThisWeek' => 0, // Placeholder for actual calculation
            'missedDaysThisWeek' => 0,    // Placeholder for actual calculation
        ];
    }
    
    /**
     * Get emotion trends for the client.
     */
    private function getEmotionTrends(User $user): array
    {
        $client = $user->client;
        
        return [
            'emotionAverages' => [], // Placeholder for actual emotion data
            'emotionTrends' => [],   // Placeholder for actual emotion trend data
            'highestEmotions' => [], // Placeholder for highest emotion data
        ];
    }
    
    /**
     * Get skill usage data for the client.
     */
    private function getSkillUsage(User $user): array
    {
        $client = $user->client;
        
        return [
            'mostUsedSkills' => [],      // Placeholder for most used skills
            'skillUsageByDay' => [],     // Placeholder for skill usage by day
            'skillEffectiveness' => [],  // Placeholder for skill effectiveness data
        ];
    }
    
    /**
     * Get target behavior data for the client.
     */
    private function getTargetBehaviors(User $user): array
    {
        $client = $user->client;
        
        return [
            'targetBehaviorTrends' => [], // Placeholder for behavior trends
            'urgeIntensity' => [],        // Placeholder for urge intensity data
            'substanceUseTrends' => [],   // Placeholder for substance use trends
        ];
    }
    
    /**
     * Get upcoming actions for the client.
     */
    private function getUpcomingActions(User $user): array
    {
        $client = $user->client;
        
        return [
            'upcomingAppointments' => [], // Placeholder for upcoming appointments
            'pendingAssignments' => [],   // Placeholder for pending assignments
            'reminders' => [],            // Placeholder for reminders
        ];
    }
}
