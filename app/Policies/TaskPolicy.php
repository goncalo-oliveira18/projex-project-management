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
        return ($task->taskTable->getProject->members->contains($account->id) || $task->taskTable->getProject->ispublic || $task->taskTable->getProject->archived || $account->admin);
    }

    /**
     * Determine if the account can update the task.
     */
    public function update(Account $account, Task $task)
    {
        return ($task->taskTable->getProject->members->contains($account->id));
    }

    public function coordinatorAccess(Account $account, Task $task){
        $coordinator = $task->taskTable->getProject->coordinator; // Obter o projeto relacionado à tarefa
        return ($coordinator=== $account->id);
    }

    public function addDeadline(Account $account, Task $task)
    {
        return $this->coordinatorAccess($account, $task);
    }   


    /**
     * Determine if the account can delete the task.
     */
    public function delete(Account $account, Task $task)
    {
        return ($task->taskTable->getProject->members->contains($account->id));
    }

    /**
     * Determine if the account can mark the task as completed.
     */
    public function completed(Account $account, Task $task)
    {
        return ($task->taskTable->getProject->members->contains($account->id));
    }
    /**
     * Determine if the account can mark the task as uncompleted.
     */
    public function uncompleted(Account $account, Task $task)
    {
        return ($task->taskTable->getProject->members->contains($account->id));
    }

    /**
     * Determine if the account can change the position of a task.
     */
    public function changePosition(Account $account, Task $task)
    {
        return ($task->taskTable->getProject->members->contains($account->id));
    }

    /**
     * Determine if the account can create a task.
     */
    public function store(Account $account, Task $task)
    {
        return ($task->taskTable->getProject->members->contains($account->id));
    }

    /**
     * Determine if the account can change a task's accounts assignment
     */
    public function changeAccountAssignment(Account $account, Task $task)
    {
        return ($task->taskTable->getProject->members->contains($account->id));
    }
    /**
     * Determine if the account can post a comment to a task
     */
    public function postComment(Account $account, Task $task)
    {
        return ($task->taskTable->getProject->members->contains($account->id));
    }

}
