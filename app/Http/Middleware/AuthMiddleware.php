<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            // Return JSON response for AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please log in to continue.',
                    'redirect' => route('login')
                ], 401);
            }
            
            return redirect()->route('login')->with('error', 'Please log in to access this page.');
        }

        $user = Auth::user();

        // If roles are specified, check if user has the required role
        if (!empty($roles)) {
            if (!in_array($user->role, $roles)) {
                abort(403, 'Unauthorized. You do not have permission to access this page.');
            }
        }

        // Add user info to request for easy access in controllers
        $request->merge([
            'auth_user' => $user,
            'user_role' => $user->role,
            'user_name' => $user->name
        ]);

        return $next($request);
    }
}
