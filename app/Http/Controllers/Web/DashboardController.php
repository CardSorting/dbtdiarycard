<?php

namespace App\Http\Controllers\Web;

use App\Domain\Entities\User;
use App\Http\Controllers\Controller;
use App\Infrastructure\Services\Dashboard\DashboardServiceFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * @var DashboardServiceFactory
     */
    protected $dashboardServiceFactory;
    
    /**
     * DashboardController constructor.
     */
    public function __construct(DashboardServiceFactory $dashboardServiceFactory)
    {
        $this->dashboardServiceFactory = $dashboardServiceFactory;
        $this->middleware('auth');
    }
    
    /**
     * Display the dashboard for the authenticated user.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();
        
        try {
            $dashboardService = $this->dashboardServiceFactory->createForUser($user);
            
            // Check if the user can access the dashboard
            if (!$dashboardService->canAccess($user)) {
                return view('dashboard.unauthorized');
            }
            
            // Get the dashboard data for the user
            $dashboardData = $dashboardService->getDashboardData($user);
            
            // Determine which dashboard view to display based on the user's role
            $viewName = 'dashboard.' . strtolower($user->role->value);
            
            // Handle "case_manager" role which uses underscore in the view name
            if ($user->role === \App\Domain\Enums\UserRole::CaseManager) {
                $viewName = 'dashboard.case_manager';
            }
            
            return view($viewName, [
                'dashboardData' => $dashboardData,
            ]);
        } catch (\Exception $e) {
            // Handle errors, for example, if no dashboard service is available for the user's role
            return view('dashboard.error', [
                'errorMessage' => $e->getMessage(),
            ]);
        }
    }
}
