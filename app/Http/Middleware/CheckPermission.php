<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->status !== 'active') {
            auth()->logout();

            return redirect()->route('login')->withErrors(['email' => 'Your account is currently '.$user->status.'.']);
        }

        if (! $user->hasPermission($permission)) {
            abort(403, 'Unauthorized: missing permission '.$permission);
        }

        return $next($request);
    }
}
