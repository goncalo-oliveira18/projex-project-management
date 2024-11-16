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
        //$this->authorize('view', $project); aaa morre
        $taskTables = $project->taskTables()->with('tasks')->orderBy('position')->get();

        return view('pages.taskTables', ['taskTables' => $taskTables]);
    }

}