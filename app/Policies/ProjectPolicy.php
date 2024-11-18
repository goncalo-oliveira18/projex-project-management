<?php

namespace App\Policies;

use App\Models\Account;
use App\Models\Project;
use Illuminate\Auth\Access\Response;

class ProjectPolicy
{
    
    public function memberAccess(Account $account, Project $project){
        if ($project->archived) return FALSE;
        //dd($account->id, $project->members->pluck('id'));
        if ($project->members->contains('id', $account->id)) {
            return true;
        }
        return false;
    }
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Account $account): bool
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Account $account, Project $project): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Account $account): bool
    {
        //
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Account $account, Project $project): bool
    {
        //
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Account $account, Project $project): bool
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Account $account, Project $project): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Account $account, Project $project): bool
    {
        //
    }
}
