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
            'description' => 'nullable|string|max:255',
            'delivery_date' => 'nullable|date',
            'priority' => 'required|in:High,Medium,Low',
        ]);
        if ($request->has('delivery_date') && $request->delivery_date) {
            $deliveryDate = strtotime($request->delivery_date);
            $startDate = strtotime($task->start_date);
            $formattedStartDate = date('Y-m-d', $startDate);
            if ($deliveryDate < $startDate) {
                return response()->json([
                    'errors' => [
                        'delivery_date' => ['The delivery date must be after or equal to the start date: ' . $formattedStartDate,],
                    ]
                ], 422);
            }
        }
        $task->update($validatedData);
        return response()->json(['success' => true, 'message' => 'Task updated successfully.']);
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
        return redirect()->route('project.show', $task->taskTable->project)->with('success', 'Task deactivated successfully.');
    }

    /**
     * Mark a task as completed.
     */
    public function complete($id)
    {
        $task = Task::findOrFail($id);
        $task->update(['finish_date' => now()]);

        return redirect()->route('project.show', $task->taskTable->project)->with('success', 'Task deactivated successfully.');
    }

    /**
     * Mark a task as incompleted.
     */
    public function incomplete($id)
    {
        $task = Task::findOrFail($id);
        $task->update(['finish_date' => null]);

        return redirect()->route('project.show', $task->taskTable->project)->with('success', 'Task deactivated successfully.');
    }

    public function store(Request $request, TaskTable $taskTable)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'delivery_date'=> 'nullable|date|after_or_equal:start_date',
            'priority' => 'required|in:High,Medium,Low',
        ]);

        $pos = $taskTable->tasks()->count() + 1;

        $task = new Task();
        $task->task_table = $taskTable->id;
        $task->name = $validatedData['name'];
        $task->description = $validatedData['description'];
        $task->delivery_date = $validatedData['delivery_date'];
        $task->priority = $validatedData['priority'];
        $task->position = $pos;

        $task->save();

        return response()->json(['success' => true, 'message' => 'Task created successfully.']);
    }

    public function removeUser(Task $task, Account $user)
    {
        $task->accounts()->detach($user->id);

        return redirect()->back()->with('success', 'User removed from the task successfully.');
    }
}
