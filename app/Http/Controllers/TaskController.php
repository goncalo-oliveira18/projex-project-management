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
        $this->authorize('view', $task);
        return response()->json($task);
    }
    

    /**
     * Update the task in the database.
     */
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $this->authorize('update', $task);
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
        $task = Task::findOrFail($id);
        $this->authorize('delete', $task);
        DB::transaction(function () use ($task) {
            $oldTaskTableId = $task->task_table;
            $oldPosition = $task->position;
            $deletedTasksTable = TaskTable::where('project', $task->taskTable->project)
                ->where('name', 'Deleted tasks')
                ->firstOrFail();

            $task->update(['position' => $deletedTasksTable->tasks()->count() + 1,'task_table' => $deletedTasksTable->id]);

            $tasksOld = DB::table('task')
                ->where('task_table', $oldTaskTableId)
                ->where('position', '>', $oldPosition)
                ->orderBy('position')
                ->get();

            foreach ($tasksOld as $taskUpdate) {
                $tempTask = Task::findOrFail($taskUpdate->id);
                $tempTask->update(['position' => $taskUpdate->position - 1]);
            }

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
        $this->authorize('complete', $task);
        $task->update(['finish_date' => now()]);

        return redirect()->route('project.show', $task->taskTable->project)->with('success', 'Task deactivated successfully.');
    }

    /**
     * Mark a task as incompleted.
     */
    public function incomplete($id)
    {
        $task = Task::findOrFail($id);
        $this->authorize('incomplete', $task);
        $task->update(['finish_date' => null]);

        return redirect()->route('project.show', $task->taskTable->project)->with('success', 'Task deactivated successfully.');
    }

    public function store(Request $request, TaskTable $taskTable)
    {
        $this->authorize('store', $taskTable->getProject());
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'delivery_date'=> 'nullable|date|after_or_equal:today',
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

    // TRAN8: change task position
    public function changeTaskPosition($task, $posDest, $tableDest)
    {
        try {
            $taskId = $task;
            $newPosition = $posDest;
            $newTaskTableId = $tableDest;
            DB::transaction(function () use ($taskId, $newPosition, $newTaskTableId) {
                // Retrieve the old task table and position
                $task = Task::findOrFail($taskId);
                $oldTaskTableId = $task->task_table;
                $oldPosition = $task->position;

                if ($oldTaskTableId === $newTaskTableId) {
                    if ($oldPosition < $newPosition) $newPosition = $newPosition - 1;
                    if ($oldPosition === $newPosition) return;

                    $tempPosition = DB::table('task')
                        ->where('task_table', $newTaskTableId)
                        ->select(DB::raw('COALESCE(MAX(position), 0) + 1 as next_position'))
                        ->value('next_position');
                    $task->update(['position' => $tempPosition]);

                    $tasksNew = DB::table('task')
                        ->where('task_table', $newTaskTableId)
                        ->where('position', '>=', $newPosition)
                        ->where('position', '<', $oldPosition)
                        ->orderByDesc('position')
                        ->get();

                    foreach ($tasksNew as $taskUpdate) {
                        $tempTask = Task::findOrFail($taskUpdate->id);
                        $tempTask->update(['position' => $taskUpdate->position + 1]);
                    }

                    $tasksOld = DB::table('task')
                        ->where('task_table', $oldTaskTableId)
                        ->where('position', '<=', $newPosition)
                        ->where('position', '>', $oldPosition)
                        ->orderBy('position')
                        ->get();

                    foreach ($tasksOld as $taskUpdate) {
                        $tempTask = Task::findOrFail($taskUpdate->id);
                        $tempTask->update(['position' => $taskUpdate->position - 1]);
                    }

                    $task->update(['position' => $newPosition]);
                }
                else {
                    $tasksNew = DB::table('task')
                        ->where('task_table', $newTaskTableId)
                        ->where('position', '>=', $newPosition)
                        ->orderByDesc('position')
                        ->get();

                    foreach ($tasksNew as $taskUpdate) {
                        $tempTask = Task::findOrFail($taskUpdate->id);
                        $tempTask->update(['position' => $taskUpdate->position + 1]);
                    }

                    $task->update(['position' => $newPosition, 'task_table' => $newTaskTableId]);

                    $tasksOld = DB::table('task')
                        ->where('task_table', $oldTaskTableId)
                        ->where('position', '>', $oldPosition)
                        ->orderBy('position')
                        ->get();

                    foreach ($tasksOld as $taskUpdate) {
                        $tempTask = Task::findOrFail($taskUpdate->id);
                        $tempTask->update(['position' => $taskUpdate->position - 1]);
                    }
                }
            });
        } catch (\Exception $e) {
            // Handle exceptions and rollback
            report($e);
            return response()->json(['error' => 'Failed to update task position.'], 500);
        }

        return response()->json(['success' => 'Task position updated successfully.']);
    }
}
