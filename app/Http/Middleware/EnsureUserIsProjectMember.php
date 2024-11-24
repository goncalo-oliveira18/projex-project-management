<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsProjectMember
{
    public function handle(Request $request, Closure $next)
    {
        // Retrieve the project from the route
        $projectId = $request->route('project');

        // Find the project using the ID
        $project = Project::findOrFail($projectId);

        if (!$project || !$project->members->contains(Auth::id())) {
            abort(403, 'You do not have access to this project.');
        }

        return $next($request);
    }
}