<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use App\Models\Account;
use App\Models\Project;
use App\Models\ProjectEvent;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;


class AdminController extends Controller
{
    //para admin
    public function listUsers(Request $request)
    {
        $search_users = $request->input('search_users', '');
        $search_projects = $request->input('search_projects', '');
        $tab = $request->input('tab', 'users');

        $users = collect();
        $blocked_users = collect();
        $projects = collect();
        $search = '';
    
        if ($tab === 'users') {
            $projects = Project::orderBy('id', 'asc')->paginate(10);
            $search = $search_users; 
            $users = Account::where('id', '!=', 0)
                ->where(function ($query) use ($search_users) {
                    if ($search_users) {
                        $query->where('name', 'ILIKE', '%' . $search_users . '%');
                    }
                })
                ->with('accountImage')
                ->paginate(10, ['*'], 'all_users');
    
            $blocked_users = Account::where('id', '!=', 0)->where('blocked', true)
                ->where(function ($query) use ($search_users) {
                    if ($search_users) {
                        $query->where('name', 'ILIKE', '%' . $search_users . '%');
                    }
                })
                ->with('accountImage')
                ->paginate(10, ['*'], 'blocked_users');
        } elseif ($tab === 'projects') {
            $users = Account::where('id', '!=', 0)->with('accountImage')->orderBy('id', 'asc')->paginate(10, ['*'], 'all_users');
            $blocked_users = Account::where('id', '!=', 0)->where('blocked', true)->with('accountImage')->orderBy('id', 'asc')->paginate(10, ['*'], 'blocked_users');


            $search = $search_projects;
            $projects = Project::where(function ($query) use ($search_projects) {
                if ($search_projects) {
                    $query->where('name', 'ILIKE', '%' . $search_projects . '%')
                          ->orWhere('description', 'ILIKE', '%' . $search_projects . '%');
                }
            })
            ->paginate(10);
        }
    
        return view('pages.admin', compact('users', 'blocked_users', 'projects', 'tab', 'search_users', 'search_projects', 'search'));
    }
    



    public function searchAjax(Request $request)
    {
        if (!Auth::check()) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Not logged-in.',
            ]);
            return redirect('/login');
        }
        else{
            $search = $request->input('search', '');
            $users = Account::where('id', '!=', 0)
                ->where(function ($query) use ($search) {
                    $query->where('name', 'ILIKE', '%' . $search . '%')
                        ->orWhere('email', 'ILIKE', '%' . $search . '%');
                })
                ->orderBy('name', 'asc')
                ->limit(10)
                ->get();
            return response()->json(['users' => $users]);
        }
    }

    public function searchProjectsAjax(Request $request)
    {
        if (!Auth::check()) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Not logged-in.',
            ]);
            return redirect('/login');
        }
        else{
            $search = $request->input('search', '');
            $projects = Project::where(function ($query) use ($search) {
                    $query->where('name', 'ILIKE', '%' . $search . '%')
                        ->orWhere('descriprion', 'ILIKE', '%' . $search . '%');
                })
                ->orderBy('name', 'asc')
                ->limit(10)
                ->get();
            return response()->json(['projects' => $projects]);
        }
    }


    public function blockAccount($id)
    {
        try {
            $user = Account::findOrFail($id);
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'The requested user could not be found.',
            ]);
            return redirect()->back();
        }

        $user->blocked = !$user->blocked;
        $user->save();

        if ($user->blocked) {
            session()->flash('message', [
                'type' => 'success',
                'text' => 'User blocked successfully.',
            ]);
        }
        else {
            session()->flash('message', [
                'type' => 'success',
                'text' => 'User unblocked successfully.',
            ]);
        }

        $message = $user->blocked ? 'User blocked successfully.' : 'User unblocked successfully.';

        return redirect()->back()->with('success', $message);
    } 
    
    public function changeCoordinator(Request $request, $projectId, $newCoordinatorId)
    {
        try {
            $project = Project::findOrFail($projectId);
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'The requested project could not be found.',
            ]);
            return redirect()->back()->with('error', 'The requested project could not be found');
        }
        try {
            $newCoordinator = Account::findOrFail($newCoordinatorId);
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'The requested account could not be found.',
            ]);
            return redirect()->back()->with('error', 'The requested account could not be found');
        }
        try {
            $this->authorize('changeCoordinator', $project);
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return redirect()->back()->with('error', 'Failed changing project coordinator');
        }
        $project->update(['project_coordinator_id' => $newCoordinator->id]);
        session()->flash('message', [
            'type' => 'success',
            'text' => 'Project coordinator changed successfully.',
        ]);
        return redirect()->back()->with('success', 'Project coordinator changed successfully');
    }

    public function delete(Request $request, $id)
    {     
        $user = Account::findOrFail($id);

        if ($user->email === 'unknown@example.com') {
            return redirect()->back()->with('error', 'Cannot delete the Unknown user.');
        }
        $unknownUser = Account::where('email', 'unknown@example.com')->first(); 

        if (!$unknownUser) {
            throw new \Exception('Unknown user not found. Please create it first.');
        }

        DB::transaction(function () use ($user, $unknownUser, $request) {
            // Desabilitar triggers
            DB::statement('ALTER TABLE project_member DISABLE TRIGGER delete_project_member;');
            DB::statement('ALTER TABLE account_task DISABLE TRIGGER check_account_membership_in_project;');
            DB::statement('ALTER TABLE account_task DISABLE TRIGGER notify_task_assigned;');
            DB::statement('ALTER TABLE account_task DISABLE TRIGGER check_account_assigned_once;');

            $projects = Project::where('project_coordinator_id', $user->id)->get();
    
            foreach ($projects as $project) {
                $newCoordinator = Account::where('id', '!=', $user->id)->first();
                
                if ($newCoordinator) {
                    $this->changeCoordinator($request, $project->id, $newCoordinator->id);
                } else {
                    session()->flash('message', [
                        'type' => 'error',
                        'text' => 'No available coordinator to replace.',
                    ]);
                    return redirect()->back()->with('error', 'No available coordinator to replace');
                }
            }

            $projectsAsMember = $user->projects()->get();
            foreach ($projectsAsMember as $project) {
                $project->members()->syncWithoutDetaching([$unknownUser->id => ['is_favourite' => false]]);
                $project->members()->detach($user->id);
            }
            
            $user->tasks()->each(function ($task) use ($unknownUser) {
                if (!$task->accounts->contains($unknownUser->id)) {
                    $task->accounts()->syncWithoutDetaching([$unknownUser->id => ['account' => $unknownUser->id]]);
                }
                
            });

            ProjectEvent::where('account', $user->id)->update(['account' => $unknownUser->id]);

            $user->comments()->update(['account' => $unknownUser->id]);

            $user->forumMessages()->update(['account' => $unknownUser->id]);

            DB::statement('ALTER TABLE account_task ENABLE TRIGGER notify_task_assigned;');
            DB::statement('ALTER TABLE project_member ENABLE TRIGGER delete_project_member;');
            DB::statement('ALTER TABLE account_task ENABLE TRIGGER check_account_membership_in_project;');
        });
        
        try {
            $user->delete();
            session()->flash('message', [
                'type' => 'success',
                'text' => 'User deleted successfully.',
            ]);
            return redirect()->back()->with('success', 'User deleted successfully');
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Error deleting the user.',
            ]);
            return redirect()->back()->with('error', 'Error deleting the user');
        }

        return redirect()->route('admin.users')->with('success', 'User deleted and tasks reassigned.');
    }
}
