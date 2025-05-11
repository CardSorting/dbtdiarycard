<?php

namespace App\Infrastructure\Services\Dashboard;

use App\Domain\Entities\AttendanceRecord;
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
        
        // Load the organization relationship to ensure it's available
        $peerMentor = $user->peerMentor()->with('organization')->first();
        
        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
                'organization' => $peerMentor->organization ? [
                    'id' => $peerMentor->organization->id,
                    'name' => $peerMentor->organization->name,
                    'status' => $peerMentor->organization->status,
                ] : null,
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
        
        // Get today's date to filter attendance records
        $today = now()->startOfDay();
        $tomorrow = $today->copy()->addDay();
        
        // Get recent attendance records created by this peer mentor
        $recentAttendanceRecords = $peerMentor->attendanceRecords()
            ->with(['client.user'])
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->get();
        
        // Get all attendance records for today
        $todayRecords = $peerMentor->attendanceRecords()
            ->whereDate('start_time', $today)
            ->get();
        
        // Get all clients assigned to this peer mentor
        $clients = $peerMentor->clients()->get();
        
        // Calculate attendance statistics
        $presentCount = $todayRecords->count(); // Count records as present
        
        // Count absent clients (clients with no attendance record today)
        $presentClientIds = $todayRecords->pluck('client_id')->unique();
        $absentCount = $clients->whereNotIn('id', $presentClientIds)->count();
        
        // Count late arrivals (those who arrived more than 15 minutes after scheduled start)
        $lateCount = $todayRecords->filter(function($record) {
            // Consider clients late if they arrived more than 15 minutes after their scheduled start
            $scheduledStart = $record->start_time->copy()->subMinutes(15);
            return $record->created_at->gt($scheduledStart);
        })->count();
        
        return [
            'recentAttendanceRecords' => $recentAttendanceRecords,
            'attendanceStats' => [
                'present' => $presentCount,
                'absent' => $absentCount,
                'late' => $lateCount,
            ],
        ];
    }
    
    /**
     * Get behavioral notes for the peer mentor's clients.
     */
    private function getBehavioralNotes(User $user): array
    {
        $peerMentor = $user->peerMentor;
        
        // Get recent behavioral notes created by this peer mentor
        $recentBehavioralNotes = $peerMentor->behavioralNotes()
            ->with(['client.user'])
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->get();
        
        // Get notes that need feedback (those with a 'requires_follow_up' flag)
        $pendingFeedback = $peerMentor->behavioralNotes()
            ->with(['client.user'])
            ->where('requires_follow_up', true)
            ->orderBy('created_at', 'DESC')
            ->get();
        
        return [
            'recentBehavioralNotes' => $recentBehavioralNotes,
            'pendingFeedback' => $pendingFeedback,
        ];
    }
    
    /**
     * Get upcoming activities for the peer mentor.
     */
    private function getUpcomingActivities(User $user): array
    {
        $peerMentor = $user->peerMentor;
        $now = now();
        $today = $now->copy()->startOfDay();
        $tomorrow = $now->copy()->addDay()->startOfDay();
        $nextWeek = $now->copy()->addWeek()->startOfDay();
        
        // Get activities for today
        $todayActivities = AttendanceRecord::where(function($query) use ($peerMentor) {
                $query->where('recorded_by_id', $peerMentor->id)
                      ->orWhereHas('client', function($q) use ($peerMentor) {
                          $q->whereIn('id', $peerMentor->clients()->pluck('id'));
                      });
            })
            ->whereDate('start_time', '>=', $today)
            ->whereDate('start_time', '<', $tomorrow)
            ->orderBy('start_time')
            ->get();
        
        // Get upcoming activities (next 7 days)
        $upcomingActivities = AttendanceRecord::where(function($query) use ($peerMentor) {
                $query->where('recorded_by_id', $peerMentor->id)
                      ->orWhereHas('client', function($q) use ($peerMentor) {
                          $q->whereIn('id', $peerMentor->clients()->pluck('id'));
                      });
            })
            ->whereDate('start_time', '>=', $tomorrow)
            ->whereDate('start_time', '<', $nextWeek)
            ->orderBy('start_time')
            ->get();
        
        // Get activity reminders (activities starting soon)
        $activityReminders = AttendanceRecord::where(function($query) use ($peerMentor) {
                $query->where('recorded_by_id', $peerMentor->id)
                      ->orWhereHas('client', function($q) use ($peerMentor) {
                          $q->whereIn('id', $peerMentor->clients()->pluck('id'));
                      });
            })
            ->whereDate('start_time', '>=', $now)
            ->whereDate('start_time', '<=', $now->copy()->addHours(2))
            ->orderBy('start_time')
            ->get();
        
        return [
            'todayActivities' => $todayActivities,
            'upcomingActivities' => $upcomingActivities,
            'activityReminders' => $activityReminders,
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
