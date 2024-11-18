<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskTable;
use App\Models\ProjectEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * Show the task details page.
     */
    public function show($id)
    {
        $task = Task::findOrFail($id);
        return view('pages.task', compact('task'));
    }

    /**
     * Show the form to edit the task.
     */
    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return view('pages.taskEdit', compact('task'));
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
            'position' => 'required|integer',
        ]);

        $task->update($validatedData);

        return redirect()->route('task', $task->id)->with('success', 'Task updated successfully.');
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

        return redirect()->route('task', $task->id)->with('success', 'Task marked as completed.');
    }

    /**
     * Mark a task as icompleted.
     */
    public function incomplete($id)
    {
        $task = Task::findOrFail($id);
        $task->update(['finish_date' => null]);

        return redirect()->route('task', $task->id)->with('success', 'Task marked as incompleted.');
    }
}
