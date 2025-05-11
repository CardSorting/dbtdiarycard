<?php

namespace App\Domain\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Enterprise = 'enterprise';
    case OrganizationAdmin = 'organization_admin';
    case Therapist = 'therapist';
    case CaseManager = 'case_manager';
    case PeerMentor = 'peer_mentor';
    case PeerSupervisor = 'peer_supervisor';
    case Client = 'client';
}
