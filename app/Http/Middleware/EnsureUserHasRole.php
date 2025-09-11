<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if(!$request->user()) {
            abort(403, 'UNAUTHORIZED ACTION');
        }

        foreach($roles as $role) {
            $requiredRole = Role::tryFrom($role);

            if($requiredRole && $request->user()->role === $requiredRole) {
                return $next($request);
            }
        }

        // If no matching role was found
        abort(403, 'UNAUTHORIZE ACTION');

    }
}
