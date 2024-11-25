<?php


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskTable;

class EnsureUserIsProjectCoordinator
{
    public function handle(Request $request, Closure $next)
    {
        $projectId = null;

        Log::info('Middleware Debugging: Request received', [
            'route_parameters' => $request->route()->parameters(),
            'authenticated_user_id' => Auth::id(),
        ]);

        // 1. Check if project is directly passed in the route
        if ($request->route('project') !== null) {
            $projectParam = $request->route('project'); // Could be a model or an ID
            if ($projectParam instanceof Project) {
                $projectId = $projectParam->id; // If it's a model, get its ID
                Log::info('Project resolved from route model binding', ['project_id' => $projectId]);
            } else {
                $projectId = $projectParam; // If it's not a model, assume it's the raw ID
                Log::info('Project ID directly found in route', ['project_id' => $projectId]);
            }
        }
        else{
            Log::error('Middleware Error: Unable to determine project');
            abort(403, 'Unable to determine project.');
        }
        // 5. Check if the authenticated user is the project coordinator
        $project = Project::findOrFail($projectId);
        if ($project->project_coordinator_id !== Auth::id()) {
            Log::error('Middleware Error: User is not the coordinator of the project', [
                'user_id' => Auth::id(),
                'coordinator_id' => $project->project_coordinator_id,
                'project_id' => $projectId,
            ]);
            abort(403, 'You do not have access to this project.');
        }

        else{
            Log::info('Middleware passed: User is a project coordinator', [
            'user_id' => Auth::id(),
            'project_id' => $projectId,
            ]);
        }

        return $next($request);
    }
}
