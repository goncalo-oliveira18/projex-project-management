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


class AdminController extends Controller
{
    //para admin
    public function listAccounts(Request $request)
    {
        $search_users = $request->input('search', '');
        $filter = $request->input('filter', null);
        $search_projects = $request->input('search_projects', '');

        $tab = $request->input('tab', 'users');

        $projects = collect();
        $search = '';

        if ($tab === 'users') {
            $projects = Project::orderBy('id', 'asc')->paginate(10);
            $query = Account::where('id', '!=', 0);  // Start the query to get users

            // Apply search filter if there's a search term
            if ($search_users) {
                $query->where('name', 'ILIKE', '%' . $search_users . '%');
            }

            // Apply filter for blocked users
            if ($filter === 'Blocked') {
                $query->where('blocked', true);
            } elseif ($filter === 'Not Blocked') {
                $query->where('blocked', false);
            }

            // Get the users based on the filter and search criteria
            $users = $query->with('accountImage')  // Optionally include related data like images
            ->orderBy('id')  // Sort by ID or any other field
            ->paginate(10);  // Paginate results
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
        return view('pages.admin', compact('users', 'projects', 'tab', 'search_users', 'search_projects', 'search', 'filter'));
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
    
    
    
}
