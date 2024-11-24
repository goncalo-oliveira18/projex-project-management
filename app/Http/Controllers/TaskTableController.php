<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TaskTable;
use App\Models\Project;
use App\Models\Account;



class TaskTableController extends Controller{


    public function show(Project $project, Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search', '');
        $taskTables = $project->taskTables()->with('tasks')->orderBy('position')->get();
        $isCoordinator = Auth::user()->id === $project->project_coordinator_id;
        return view('pages.projectTaskTables', ['user' => $user,'project' => $project, 'taskTables' => $taskTables,'search' => $search, 'isCoordinator'=>$isCoordinator]);
    }

    public function searchAjax(Project $project, Request $request)
    {
        if (!Auth::check()){
            return redirect('/login');
        }

        else {
            $search = $request->input('search', '');
            /*$taskTables = $project->taskTables()->with('tasks')->selectraw(
                "*, ts_rank(tsvectors, to_tsquery('simple', websearch_to_tsquery('simple', ?)::text || ':*')) as rank",
                [$search]
            )->whereRaw(
                "tsvectors @@ to_tsquery('simple', websearch_to_tsquery('simple', ?)::text || ':*')",
                [$search]
            )->orderByDesc('rank')->get();*/

            $tasks = $project->taskTables()->with(['tasks' => function ($query) use ($search) {
                if ($search) {
                    $query->selectraw(
                        "*, ts_rank(tsvectors, to_tsquery('simple', websearch_to_tsquery('simple', ?)::text || ':*')) as rank",
                        [$search]
                    )->whereRaw(
                        "tsvectors @@ to_tsquery('simple', websearch_to_tsquery('simple', ?)::text || ':*')",
                        [$search]
                    )->orderByDesc('rank')->get();
                }
            }])->orderBy('position')->get();

            return response()->json(['taskTables' => $tasks]);
        }
    }


    public function store(Project $project, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Check if the task table name already exists within the given project
        $existingTaskTable = $project->taskTables()->where('name', $request->name)->first();

        // If the name exists, return an error response
        if ($existingTaskTable) {
            return response()->json([
                'errors' => [
                    'name' => ['The task table name already exists in this project.'],
                ]
            ], 422); // 422 Unprocessable Entity (validation error)
        }

        //default vai para ultima posiçao
        $pos = $project->taskTables()->count() + 1;

        $taskTable = new TaskTable();
        $taskTable->name = $request->name;
        $taskTable->project = $project->id;
        $taskTable->position = $pos;

        $taskTable->save();
        
        return response()->json(['success' => true, 'message' => 'Task Table created successfully.']);
    }

    public function id_by_pos(Project $project, $pos)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        $taskTable = $project->taskTables()->where('position', $pos)->first();

        if ($taskTable) return response()->json(['table_id' => $taskTable->id]);
        return response()->json(['error' => 'Task table not found'], 404);
    }
}