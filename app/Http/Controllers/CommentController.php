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
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, int $taskId)
    {
        try {
            $task = Task::findOrFail($taskId);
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
        $user = Auth::user();
        if ($user->account_image_id) {
            $accountImage = $user->accountImage;
            if ($accountImage && file_exists(public_path($accountImage->image))) {
                $imagePath = $accountImage->image;
            } else {
                $imagePath = '/assets/account/defaultUser.png';
            }
        } else {
            $imagePath = '/assets/account/defaultUser.png';
        }

        return response()->json([
            'success' => 'Comment posted successfully',
            'comment' => [
                'account_image' => $imagePath, // Replace with actual field
                'account_name' => $user->name,
                'message_date' => now()->format('Y-m-d H:i:s'), // Adjust format as needed
                'message_content' => $comment->content,
            ],
        ], 200);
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
