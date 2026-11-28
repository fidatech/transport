<?php

namespace App\Http\Middleware;

use App\Tenancy\Supervisor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The owner who only looks ("Owner (view only)"): he opens every page and changes nothing.
 * Anything but reading is refused, except signing out, his own password and his preferences.
 */
class OwnerViewOnly
{
    private const OPEN = ['logout', 'preferences.*', 'profile.*', 'password.*', 'notices.*'];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user || ! tenant() || ! $user->hasRole(Supervisor::OWNER_ROLE) || $user->isAdmin()) {
            return $next($request);
        }

        abort_unless($request->isMethodSafe() || $request->routeIs(...self::OPEN), 403, __('This account can look at everything and change nothing.'));

        return $next($request);
    }
}
