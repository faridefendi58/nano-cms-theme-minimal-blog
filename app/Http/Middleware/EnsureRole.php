<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Accept one or many role slugs, e.g.:
     *   ->middleware('role:admin')
     *   ->middleware('role:admin,author')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $allowed = array_map(fn (string $r) => Role::from($r), $roles);

        if (! $user->hasAnyRole(...$allowed)) {
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
