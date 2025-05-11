<?php

namespace App\Http\Middleware;

use App\Infrastructure\Services\Dashboard\DashboardServiceFactory;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * @var DashboardServiceFactory
     */
    protected $dashboardServiceFactory;
    
    /**
     * Create a new middleware instance.
     */
    public function __construct(DashboardServiceFactory $dashboardServiceFactory)
    {
        $this->dashboardServiceFactory = $dashboardServiceFactory;
    }
    
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Redirect to the dashboard, where the correct dashboard view will be displayed
                // based on the user's role
                return redirect()->route('dashboard');
            }
        }

        return $next($request);
    }
}
