<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TaskTable;
use App\Models\Project;
use App\Models\Account;



class TaskTableController extends Controller{

    public function projectTaskTables($projectId)
    {
        if(Auth::check()){
            $account = Auth::user();

            if ($account->projects()->where('project_id', $projectId)->first()){
                $taskTables = TaskTable::where('project_id', $projectId)->get();
                return view('pages.cards', compact('taskTables', 'projectId'));
            }

        }
    }
    public function addTaskTable(Request $request, $projectId){
        if(Auth::check()){
            $account = Auth::user();

            if ($account->projects()->where('project_id', $projectId)->first()){

                $request->validate([
                    'name' => 'required|string|max:255',
                    'position' => 'required|intger|min:0',
                ]);

                $taskTable = new TaskTable();
                $taskTable-> name = request('name');
                $taskTable-> project_id = $projectId;
                //$taskTable-> project_id = 1;
                $taskTable-> position = request('position');
                $taskTable-> save();
            }
        }
    }
}