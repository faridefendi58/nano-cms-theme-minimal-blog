<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveMembership
{
    /**
     * Deny access to premium content for users without an active membership.
     * Admins bypass this gate entirely.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->canAccessPremiumContent()) {
            abort(403, 'An active membership is required to access this content.');
        }

        return $next($request);
    }
}
