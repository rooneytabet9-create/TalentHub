<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEnterprise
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

        // Check if user is enterprise
        if ($user->isEnterprise()) {
            return $next($request);
        }

        // Redirect freelancers to their dashboard
        if ($user->isFreelancer()) {
            return redirect()->route('dashboard');
        }

        // Redirect admins to enterprise dashboard
        if ($user->isAdmin()) {
            return redirect()->route('admin.enterprises.index');
        }

        // Default redirect for any other role
        return redirect()->route('dashboard');
    }
}
