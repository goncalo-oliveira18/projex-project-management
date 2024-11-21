<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\Account;
use App\Models\TaskTable;
use App\Models\ProjectEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * Show the task details page.
     */
    public function show($id)
    {
        $task = Task::findOrFail($id);
        return response()->json($task);
    }
    

    /**
     * Update the task in the database.
     */
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'delivery_date' => 'nullable|date|after_or_equal:start_date',
            'finish_date' => 'nullable|date|after_or_equal:start_date',
            'priority' => 'required|in:High,Medium,Low',
        ]);
        $task->update($validatedData);
        return redirect()->route('projects.show', $task->taskTable->project)->with('success', 'Task deactivated successfully.');
    }

    /**
     * Delete the task (deactivate it).
     */
    public function delete($id)
    {
        DB::transaction(function () use ($id) {
            $task = Task::findOrFail($id);
            $deletedTasksTable = TaskTable::where('project', $task->taskTable->project)
                ->where('name', 'Deleted tasks')
                ->firstOrFail();
            $task->update(['task_table' => $deletedTasksTable->id]);

            ProjectEvent::create([
                'account' => auth()->id(),
                'task' => $task->id,
                'date' => now(),
                'event_type' => 'Task_Deactivated',
            ]);
        });
        $task = Task::findOrFail($id);
        return redirect()->route('projects.show', $task->taskTable->project)->with('success', 'Task deactivated successfully.');
    }

    /**
     * Mark a task as completed.
     */
    public function complete($id)
    {
        $task = Task::findOrFail($id);
        $task->update(['finish_date' => now()]);

        return redirect()->route('projects.show', $task->taskTable->project)->with('success', 'Task deactivated successfully.');
    }

    /**
     * Mark a task as icompleted.
     */
    public function incomplete($id)
    {
        $task = Task::findOrFail($id);
        $task->update(['finish_date' => null]);

        return redirect()->route('projects.show', $task->taskTable->project)->with('success', 'Task deactivated successfully.');
    }

    public function create(TaskTable $taskTable)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        return view('pages.createTask', compact('taskTable'));
    }

    public function store(Request $request, TaskTable $taskTable){

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'delivery_date'=> 'nullable|date|after_or_equal:start_date',
            'finish_date' => 'nullable|date|after_or_equal:start_date',
            'priority' => 'required|in:High,Medium,Low',
        ]);

        $pos = $taskTable->tasks()->count() +1;

        $task = new Task();
        $task->task_table=$taskTable->id;
        $task-> name = $request->name;
        $task->description = $request->description;
        $task->start_date =$request->start_date;
        $task->delivery_date = $request->delivery_date;
        $task->finish_date=$request->finish_date;
        $task->priority = $request->priority;
        $task->position = $pos;

        $task->save();

        return redirect()->route('task', $task->id)->with('success', 'Task created successfully.');
    }

    public function removeUser(Task $task, Account $user)
    {
        $task->accounts()->detach($user->id);

        return redirect()->back()->with('success', 'User removed from the task successfully.');
    }
}
