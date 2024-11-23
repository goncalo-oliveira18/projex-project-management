<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use App\Models\Invitation;

class LoadHeaderData
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $invitations = Invitation::where('account', Auth::id())
                ->where('accepted',false)
                ->take(3) // Limit to the latest 3 invitations
                ->get();
            View::share('headerInvitations', $invitations);
        }

        return $next($request);
    }
}
