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
        //$this->authorize('view', $project); aaa morre
        $taskTables = $project->taskTables()->with('tasks')->orderBy('position')->get();

        return view('pages.projectTaskTables', ['user' => $user,'project' => $project, 'taskTables' => $taskTables,'search' => $search]);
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

    public function create(Project $project)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        $user = Auth::user();
        if($user->id !== $project->project_coordinator_id){
            return redirect('/project');
        }
        return view('pages.createTaskTable', ['project' => $project]);
    }

    public function store(Project $project, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        //default vai para ultima posiçao
        $pos = $project->taskTables()->count() + 1;

        $taskTable = new TaskTable();
        $taskTable->name = $request->name;
        $taskTable->project = $project->id;
        $taskTable->position = $pos;

        $taskTable->save();
        
        return redirect()->route('project.show', $project->id)->with('success', 'Projeto criado com sucesso!');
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