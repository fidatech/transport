<?php

namespace App\Http\Middleware;

use App\Tenancy\Supervisor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Every page the support account opens is written in the audit log of the company. */
class LogSupervisor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && tenant() && $user->hasRole(Supervisor::ROLE)) {
            // it looks and never changes: anything but reading is refused, whatever its permissions say
            abort_unless($request->isMethodSafe() || $request->routeIs('logout', 'preferences.*', 'notices.read'), 403);
            audit('viewed', null, 'DAB: /'.ltrim($request->path(), '/'));
        }

        return $next($request);
    }
}
