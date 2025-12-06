<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Allow all authenticated users with valid roles to access admin panel
        if (!$request->user()) {
            abort(403, 'Unauthorized access. Please login.');
        }

        // Check if user has a valid admin role
        $validRoles = ['super_admin', 'admin', 'loan_officer', 'loan_official'];
        if (!in_array($request->user()->role, $validRoles)) {
            abort(403, 'Unauthorized access. Admin privileges required.');
        }

        // Check if user is active
        if (!$request->user()->is_active) {
            abort(403, 'Your account has been deactivated. Please contact an administrator.');
        }

        return $next($request);
    }
}
