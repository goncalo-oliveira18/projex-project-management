<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use App\Models\Account;
use App\Models\Project;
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

    public function delete($id)
    {     

        $user = Account::findOrFail($id);

        // Proteger o usuário "Unknown" de ser deletado
        if ($user->email === 'unknown@example.com') {
            return redirect()->back()->with('error', 'Cannot delete the Unknown user.');
        }

        DB::transaction(function () use ($user) {
            $unknownUser = Account::where('email', 'unknown@example.com')->first();
    
            if (!$unknownUser) {
                $unknownUser = Account::create([
                    'name' => 'Unknown',
                    'email' => 'unknown@example.com',
                    'password' => bcrypt('defaultpassword'), // Caso o "Unknown" não exista
                ]);
            }

        foreach ($user->tasks as $task) {
            
            try {
                
                $validatedData = [
                    'account' => $unknownUser->id, 
                    
                ];

                $this->update($task->id, $validatedData);
            } catch (\Exception $e) {
                Log::error('Error updating task during user deletion: ' . $e->getMessage());
            }
        }
        });

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted and tasks reassigned.');
    }
}
