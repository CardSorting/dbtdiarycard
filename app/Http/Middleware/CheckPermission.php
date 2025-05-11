<?php

namespace App\Http\Middleware;

use App\Domain\Enums\Permission;
use App\Domain\Services\Interfaces\PermissionServiceInterface;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * The permission service instance.
     */
    protected $permissionService;

    /**
     * Create a new middleware instance.
     */
    public function __construct(PermissionServiceInterface $permissionService)
    {
        $this->permissionService = $permissionService;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Convert the permission string to a Permission enum
        $permissionEnum = Permission::tryFrom($permission);
        
        if (!$permissionEnum || !$this->permissionService->hasPermission($user, $permissionEnum)) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
