<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFreelancer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is unauthenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Check if user is freelancer
        if ($user->isFreelancer()) {
            return $next($request);
        }

        // Redirect enterprise users to their dashboard
        if ($user->isEnterprise()) {
            return redirect()->route('admin.enterprises.index');
        }

        // Redirect admins to enterprise dashboard as well
        if ($user->isAdmin()) {
            return redirect()->route('admin.enterprises.index');
        }

        // Default redirect for any other role
        return redirect()->route('admin.enterprises.index');
    }
}
