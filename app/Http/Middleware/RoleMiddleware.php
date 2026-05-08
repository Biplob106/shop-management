<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_active) {
            abort(403, 'আপনার অ্যাকাউন্ট নিষ্ক্রিয়।');
        }

        if (! $user->hasRole($roles)) {
            abort(403, 'এই পেজে আপনার অ্যাক্সেস নেই।');
        }

        return $next($request);
    }
}
