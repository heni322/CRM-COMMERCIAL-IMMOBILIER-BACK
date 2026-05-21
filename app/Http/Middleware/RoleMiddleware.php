<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, $role)
    {
        // Check if the user has the required role
        if ($request->user()->hasRole($role)) {
            return $next($request);
        }

        // Redirect or respond accordingly if the user doesn't have the required role
        return abort(403, 'Non autorisé.');
    }
}
