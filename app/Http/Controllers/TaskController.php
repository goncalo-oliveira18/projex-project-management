<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Account;

class TaskController extends Controller
{
    public function removeUser(Task $task, Account $user)
    {
        $task->accounts()->detach($user->id);

        return redirect()->back()->with('success', 'User removed from the task successfully.');
    }
}
