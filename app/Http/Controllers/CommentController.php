<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    public function getComments(Task $task)
    {
        try {
            $this->authorize('view', $task);
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return redirect()->back();
        }
        $comments = $task->comments->get();
        $commentsWithAccount = $comments->map(function ($comment) {
            return [
                'id' => $comment->id,
                'content' => $comment->content,
                'create_date' => $comment->create_date,
                'account_name' => $comment->getAccount->name,
            ];
        });
        return response()->json($commentsWithAccount);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, int $taskId)
    {
        try {
            $task = Project::findOrFail($taskId);
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'The requested task could not be found.',
            ]);
            return response()->json(['error' => 'The requested task could not be found.'], 404);
        }
        try {
            $this->authorize('postComment', $task);
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return redirect()->back()->with('error', 'Unauthorized action.');
        }
        $request->validate([
            'messageContent' => 'required|string|max:255'
        ]);
        $comment = Comment::create([
            'account' => Auth::user()->id,
            'content' => $request->messageContent,
            'create_date' => now(),
            'task' => $task->id,
        ]);
        session()->flash('message', [
            'type' => 'success',
            'text' => 'Message posted successfully.',
        ]);
        return response()->json(['success' => 'comment posted successfully'], 200);
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
