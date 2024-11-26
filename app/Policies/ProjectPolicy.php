<?php

namespace App\Policies;

use App\Models\Account;
use App\Models\Project;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ProjectPolicy
{

    public function memberAccess(Account $account, Project $project){
        if ($project->archived) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'The requested project is archived.',
            ]);
            return false;
        }
        if ($project->members->contains('id', $account->id)) return true;
        session()->flash('message', [
            'type' => 'error',
            'text' => 'Unauthorized action.',
        ]);
        return false;
    }


    public function coordinatorAccess(Account $account, Project $project){
        if ($project->archived) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'The requested project is archived.',
            ]);
            return false;
        }
        if ($project->project_coordinator_id === $account->id) return true;
        session()->flash('message', [
            'type' => 'error',
            'text' => 'Unauthorized action.',
        ]);
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Account $account, Project $project): bool
    {
        return $this->memberAccess($account, $project);
    }

    /**
     * Determine whether the user can create Task Table models.
     */
    public function createTaskTable(Account $account, Project $project): bool
    {
        return $this->coordinatorAccess($account, $project);
    }

    /**
     * Determine whether the user can update the model (including update Tasks).
     */
    public function update(Account $account, Project $project): bool
    {
        return $this->memberAccess($account, $project);
    }

    /**
     * Determine whether the user can send an invitation
     */
    public function sendInvite(Account $account, Project $project): bool
    {
        return $this->coordinatorAccess($account, $project);
    }

    /**
     * Determine whether the user can remove another from the project
     */
    public function removeAccount(Account $account, Project $project): bool
    {
        return $this->coordinatorAccess($account, $project);
    }
}
