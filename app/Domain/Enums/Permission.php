<?php

namespace App\Domain\Enums;

enum Permission: string
{
    // System-wide permissions
    case ManageSystem = 'manage_system';
    case ViewSystemStats = 'view_system_stats';
    
    // Organization permissions
    case ManageOrganizations = 'manage_organizations';
    case ViewOrganizations = 'view_organizations';
    case ManageOrganization = 'manage_organization';
    case ViewOrganization = 'view_organization';
    
    // User management permissions
    case ManageUsers = 'manage_users';
    case ViewUsers = 'view_users';
    
    // Therapist permissions
    case ManageTherapists = 'manage_therapists';
    case ViewTherapists = 'view_therapists';
    
    // Client permissions
    case ManageClients = 'manage_clients';
    case ViewClients = 'view_clients';
    case ViewClient = 'view_client';
    
    // Diary card permissions
    case ManageDiaryCards = 'manage_diary_cards';
    case ViewDiaryCards = 'view_diary_cards';
    case ManageOwnDiaryCard = 'manage_own_diary_card';
    case ViewOwnDiaryCard = 'view_own_diary_card';
    
    // Clinical data permissions
    case ManageClinicalData = 'manage_clinical_data';
    case ViewClinicalData = 'view_clinical_data';
    
    // Reporting permissions
    case GenerateReports = 'generate_reports';
    case ViewReports = 'view_reports';
    
    // Attendance & behavioral permissions
    case ManageAttendance = 'manage_attendance';
    case ViewAttendance = 'view_attendance';
    case ManageBehavioralNotes = 'manage_behavioral_notes';
    case ViewBehavioralNotes = 'view_behavioral_notes';
    
    // Testing permissions
    case ManageTests = 'manage_tests';
    case ViewTests = 'view_tests';
    
    // Analytics permissions
    case ViewAnalytics = 'view_analytics';
    
    // Peer mentor coordination permissions
    case ManagePeerMentors = 'manage_peer_mentors';
    case ManageMentorSchedules = 'manage_mentor_schedules';
    
    // Time clock permissions
    case ManageTimeEntries = 'manage_time_entries';
    case ViewTimeEntries = 'view_time_entries';
    case ManageOwnTimeEntries = 'manage_own_time_entries';
}
