<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Domain\Entities\User;
use App\Domain\Enums\UserRole;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the dashboard.
     */
    public function index()
    {
        return view('dashboard.index');
    }
    
    /**
     * Show the WORTH monitoring dashboard.
     */
    public function worthMonitoring()
    {
        // Check if user has permission to view this dashboard
        // This is just a basic example - your actual authorization logic may differ
        $user = auth()->user();
        
        if ($user->role === UserRole::ADMIN || 
            $user->role === UserRole::THERAPIST || 
            $user->role === UserRole::ORGANIZATION_ADMIN) {
            return view('dashboard.worth-monitoring');
        }
        
        return redirect('/dashboard')->with('error', 'You do not have permission to access this page.');
    }
    
    /**
     * Show the Risk monitoring dashboard.
     */
    public function riskMonitoring()
    {
        // Check if user has permission to view this dashboard
        $user = auth()->user();
        
        if ($user->role === UserRole::ADMIN || 
            $user->role === UserRole::THERAPIST || 
            $user->role === UserRole::ORGANIZATION_ADMIN) {
            return view('dashboard.risk-monitoring');
        }
        
        return redirect('/dashboard')->with('error', 'You do not have permission to access this page.');
    }
}
