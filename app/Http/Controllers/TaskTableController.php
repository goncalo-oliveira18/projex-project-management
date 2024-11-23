<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TaskTable;
use App\Models\Project;
use App\Models\Account;



class TaskTableController extends Controller{


    public function show(Project $project)
    {
        $user = Auth::user();
        //$this->authorize('view', $project); aaa morre
        $taskTables = $project->taskTables()->with('tasks')->orderBy('position')->get();

        return view('pages.projectTaskTables', ['user' => $user,'project' => $project, 'taskTables' => $taskTables]);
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
        
        return redirect()->route('projects')->with('success', 'Projeto criado com sucesso!');
    }



}