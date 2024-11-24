<?php


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskTable;

class EnsureUserIsProjectMember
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
        // 2. Check if the route involves a task and resolve the project via the task
        elseif ($request->route('task') !== null) {
            $taskId = $request->route('task');
            Log::info('Task ID found in route', ['task_id' => $taskId]);

            try {
                $task = Task::findOrFail($taskId);
                $projectId = $task->taskTable->project;
                Log::info('Resolved project ID from task', ['project_id' => $projectId]);
            } catch (\Exception $e) {
                Log::error('Error resolving project ID from task', [
                    'task_id' => $taskId,
                    'error' => $e->getMessage(),
                ]);
            }
        }
        // 3. Check if the route involves a task table and resolve the project via the task table
        elseif ($request->route('taskTable') !== null) {
            $taskTableParam = $request->route('taskTable'); // Could be a model or an ID
            if ($taskTableParam instanceof TaskTable) {
                $projectId = $taskTableParam->project; // Directly access the project_id if it's a resolved model
                Log::info('Project resolved from TaskTable model binding', ['project_id' => $projectId]);
            } else {
                try {
                    $taskTable = TaskTable::findOrFail($taskTableParam);
                    $projectId = $taskTable->project_id;
                    Log::info('Resolved project ID from TaskTable ID', ['project_id' => $projectId]);
                } catch (\Exception $e) {
                    Log::error('Error resolving project ID from task table', [
                        'task_table_id' => $taskTableParam,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        // 4. Retrieve the project
        if ($projectId === null) {
            Log::error('Middleware Error: Unable to determine project');
            abort(403, 'Unable to determine project.');
        }

        try {
            $project = Project::with('members')->findOrFail($projectId);
            Log::info('Project retrieved successfully', ['project' => $project->toArray()]);
        } catch (\Exception $e) {
            Log::error('Error retrieving project', [
                'project_id' => $projectId,
                'error' => $e->getMessage(),
            ]);
            abort(403, 'Unable to retrieve project.');
        }

        // 5. Check if the authenticated user is a member of the project
        if (!$project->members->contains(Auth::id())) {
            Log::error('Middleware Error: User is not a member of the project', [
                'user_id' => Auth::id(),
                'project_id' => $projectId,
            ]);
            abort(403, 'You do not have access to this project.');
        }

        Log::info('Middleware passed: User is a project member', [
            'user_id' => Auth::id(),
            'project_id' => $projectId,
        ]);

        return $next($request);
    }
}
