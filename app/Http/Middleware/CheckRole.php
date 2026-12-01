<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->hasRole('super_admin') || $user->hasAnyRole($roles)) {
            return $next($request);
        }

        abort(403, 'Unauthorized role for this portal.');
    }
}
