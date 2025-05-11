<?php

namespace App\Infrastructure\Services\Dashboard;

use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;
use App\Domain\Services\Interfaces\PermissionServiceInterface;

class PeerMentorDashboardService extends AbstractDashboardService
{
    /**
     * @var ClientRepositoryInterface
     */
    private $clientRepository;
    
    /**
     * PeerMentorDashboardService constructor.
     */
    public function __construct(
        PermissionServiceInterface $permissionService,
        ClientRepositoryInterface $clientRepository
    ) {
        parent::__construct($permissionService);
        $this->clientRepository = $clientRepository;
    }
    
    /**
     * Get dashboard data for a peer mentor user.
     */
    public function getDashboardData(User $user): array
    {
        if (!$user->peerMentor) {
            return [
                'error' => 'User does not have a peer mentor profile',
            ];
        }
        
        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
            ],
            'clientStats' => $this->getClientStats($user),
            'attendanceRecords' => $this->getAttendanceRecords($user),
            'behavioralNotes' => $this->getBehavioralNotes($user),
            'upcomingActivities' => $this->getUpcomingActivities($user),
            'permissions' => $this->permissionService->getUserPermissions($user),
        ];
    }
    
    /**
     * Get the role supported by this dashboard service.
     */
    protected function getSupportedRole(): UserRole
    {
        return UserRole::PeerMentor;
    }
    
    /**
     * Get client statistics for the peer mentor.
     */
    private function getClientStats(User $user): array
    {
        $peerMentor = $user->peerMentor;
        $assignedClients = $peerMentor->clients()->get();
        
        return [
            'totalAssignedClients' => count($assignedClients),
            'recentClients' => $peerMentor->clients()->orderBy('created_at', 'DESC')->limit(5)->get(),
            'clientsByStage' => $this->getClientCountByStage($assignedClients),
        ];
    }
    
    /**
     * Get attendance records for the peer mentor's clients.
     */
    private function getAttendanceRecords(User $user): array
    {
        $peerMentor = $user->peerMentor;
        
        return [
            'recentAttendanceRecords' => [], // Placeholder for actual attendance records
            'attendanceStats' => [
                'present' => 0, // Placeholder for actual count
                'absent' => 0,  // Placeholder for actual count
                'late' => 0,    // Placeholder for actual count
            ],
        ];
    }
    
    /**
     * Get behavioral notes for the peer mentor's clients.
     */
    private function getBehavioralNotes(User $user): array
    {
        $peerMentor = $user->peerMentor;
        
        return [
            'recentBehavioralNotes' => [], // Placeholder for actual behavioral notes
            'pendingFeedback' => [],       // Placeholder for notes that need feedback
        ];
    }
    
    /**
     * Get upcoming activities for the peer mentor.
     */
    private function getUpcomingActivities(User $user): array
    {
        $peerMentor = $user->peerMentor;
        
        return [
            'todayActivities' => [],      // Placeholder for today's activities
            'upcomingActivities' => [],   // Placeholder for upcoming activities
            'activityReminders' => [],    // Placeholder for activity reminders
        ];
    }
    
    /**
     * Helper method to count clients by stage.
     */
    private function getClientCountByStage(array $clients): array
    {
        $countByStage = [];
        
        foreach ($clients as $client) {
            $stage = $client->stage ? $client->stage->value : 'unknown';
            
            if (!isset($countByStage[$stage])) {
                $countByStage[$stage] = 0;
            }
            
            $countByStage[$stage]++;
        }
        
        return $countByStage;
    }
}
