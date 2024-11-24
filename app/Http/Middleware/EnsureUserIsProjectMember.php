<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsProjectMember
{
    public function handle(Request $request, Closure $next)
    {
        $project = $request->route('project'); // Assuming you pass a project ID in the route
        
        if (!$project || !$project->members->contains(Auth::id())) {
            abort(403, 'You do not have access to this project.');
        }

        return $next($request);
    }
}