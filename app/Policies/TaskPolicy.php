<?php

namespace App\Policies;

use App\Models\Account;
use App\Models\Task;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
class TaskPolicy
{
    /**
     * Determine whether the account can view the model.
     */
    public function view(Account $account, Task $task)
    {
        if ($task->taskTable->getProject->members->contains($account->id)) return true;
        session()->flash('message', [
            'type' => 'error',
            'text' => 'Unauthorized action.',
        ]);
        return false;
    }

    /**
     * Determine if the account can update the task.
     */
    public function update(Account $account, Task $task)
    {
        if ($task->taskTable->getProject->members->contains($account->id)) return true;
        session()->flash('message', [
            'type' => 'error',
            'text' => 'Unauthorized action.',
        ]);
        return false;
    }

    /**
     * Determine if the account can delete the task.
     */
    public function delete(Account $account, Task $task)
    {
        if ($task->taskTable->getProject->members->contains($account->id)) return true;
        session()->flash('message', [
            'type' => 'error',
            'text' => 'Unauthorized action.',
        ]);
        return false;
    }

    /**
     * Determine if the account can mark the task as complete.
     */
    public function complete(Account $account, Task $task)
    {
        if ($task->taskTable->getProject->members->contains($account->id)) return true;
        session()->flash('message', [
            'type' => 'error',
            'text' => 'Unauthorized action.',
        ]);
        return false;
    }
    /**
     * Determine if the account can mark the task as incomplete.
     */
    public function incomplete(Account $account, Task $task)
    {
        if ($task->taskTable->getProject->members->contains($account->id)) return true;
        session()->flash('message', [
            'type' => 'error',
            'text' => 'Unauthorized action.',
        ]);
        return false;
    }

    /**
     * Determine if the account can change the position of a task.
     */
    public function changePosition(Account $account, Task $task)
    {   Log::info('Change position called:', [['account' => $account], ['task' => $task]]);
        if ($task->taskTable->getProject->members->contains($account->id)) return true;
        session()->flash('message', [
            'type' => 'error',
            'text' => 'Unauthorized action.',
        ]);
        return false;
    }

    /**
     * Determine if the account can create a task.
     */
    public function store(Account $account, Task $task)
    {
        if ($task->taskTable->getProject->members->contains($account->id)) return true;
        session()->flash('message', [
            'type' => 'error',
            'text' => 'Unauthorized action.',
        ]);
        return false;
    }

    /**
     * Determine if the account can remove an account assignment to a task.
     */
    public function removeAccount(Account $account, Task $task)
    {
        if ($task->taskTable->getProject->members->contains($account->id)) return true;
        session()->flash('message', [
            'type' => 'error',
            'text' => 'Unauthorized action.',
        ]);
        return false;
    }

}
