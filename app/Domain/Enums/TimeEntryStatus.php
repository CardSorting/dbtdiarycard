<?php

namespace App\Domain\Enums;

enum TimeEntryStatus: string
{
    case Active = 'active';                  // Currently clocked in
    case Completed = 'completed';            // Normal clock out
    case Modified = 'modified';              // Edited after the fact
    case PendingApproval = 'pending_approval'; // Awaiting supervisor approval
    case Approved = 'approved';              // Explicitly approved by supervisor
    case Rejected = 'rejected';              // Modification rejected
    case System = 'system';                  // System-generated (e.g., auto clock-out)
    case OnBreak = 'on_break';               // On a break (meal or rest)
    case AutoClockOut = 'auto_clock_out';    // System automatically clocked out (end of day)
    
    /**
     * Check if the time entry is currently active (clocked in).
     */
    public function isActive(): bool
    {
        return $this === self::Active;
    }
    
    /**
     * Check if the time entry is completed (clocked out).
     */
    public function isCompleted(): bool
    {
        return $this === self::Completed;
    }
    
    /**
     * Check if the time entry has been modified.
     */
    public function isModified(): bool
    {
        return $this === self::Modified;
    }
    
    /**
     * Check if the time entry is pending approval.
     */
    public function isPendingApproval(): bool
    {
        return $this === self::PendingApproval;
    }
    
    /**
     * Check if the time entry modification was rejected.
     */
    public function isRejected(): bool
    {
        return $this === self::Rejected;
    }
    
    /**
     * Check if the time entry was created by the system.
     */
    public function isSystem(): bool
    {
        return $this === self::System;
    }
    
    /**
     * Check if the time entry is approved.
     */
    public function isApproved(): bool
    {
        return $this === self::Approved;
    }
    
    /**
     * Check if the user is currently on break.
     */
    public function isOnBreak(): bool
    {
        return $this === self::OnBreak;
    }
    
    /**
     * Check if the system automatically clocked out the user.
     */
    public function isAutoClockOut(): bool
    {
        return $this === self::AutoClockOut;
    }
    
    /**
     * Check if this is a finalized time entry (either completed, approved, or system-generated).
     */
    public function isFinalized(): bool
    {
        return $this === self::Completed || 
               $this === self::Approved || 
               $this === self::System || 
               $this === self::AutoClockOut;
    }
}
