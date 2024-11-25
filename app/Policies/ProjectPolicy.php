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
        if ($project->archived) return FALSE;
        if ($project->members->contains('id', $account->id)) {
            return true;
        }
        return false;
    }


    public function coordinatorAccess(Account $account, Project $project){
        if ($project->archived) return FALSE;
        return ($project->project_coordinator_id === $account->id);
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
        Log::info('In Update Project Policy.');
        return $this->memberAccess($account, $project);
    }

    /**
     * Determine whether the user can send an invitation
     */
    public function sendInvite(Account $account, Project $project): bool
    {
        return $this->coordinatorAccess($account, $project);
    }



}
