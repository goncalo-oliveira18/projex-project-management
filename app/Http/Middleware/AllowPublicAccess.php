<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AllowPublicAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        if ($request->has('public_token') && $request->public_token === env('PUBLIC_ACCESS_TOKEN')) {
            return $next($request);
        }
        // Fallback to Sanctum or reject.
        return auth()->guard('sanctum')->check()
            ? $next($request)
            : response()->json(['message' => 'Unauthorized'], 401);
    }
}
