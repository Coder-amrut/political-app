<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Reject any authenticated user who does not have the ADMIN role.
     *
     * Authorization is derived from the database — the client cannot
     * supply or forge their own role.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        if (! method_exists($user, 'isAdmin') || ! $user->isAdmin()) {
            return response()->json([
                'message' => 'Forbidden. Administrator access required.',
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
