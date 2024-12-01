<?php

namespace App\Http\Controllers;
use App\Models\Account;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    //para admin
    public function listUsers(Request $request, $search = '')
    {
        $search = $request->input('search', '');
        if ($search) {
            $users =  Account::where('id', '!=', 0)->where(function ($query) use ($search) {
                                $query->where('name', 'ILIKE', '%' . $search . '%');
                                    //->orWhere('email', 'ILIKE', '%' . $search . '%')
                                    //->orWhere('username', 'ILIKE', '%' . $search . '%');
                            })
                            ->with('accountImage')
                            ->paginate(10, ['*'], 'all_users');
            $blocked_users =  Account::where('id', '!=', 0)->where('blocked', true)
                                ->where(function ($query) use ($search) {
                                    $query->where('name', 'ILIKE', '%' . $search . '%');
                                        //->orWhere('email', 'ILIKE', '%' . $search . '%')
                                        //->orWhere('username', 'ILIKE', '%' . $search . '%');
                                })
                                ->with('accountImage')
                                ->paginate(10, ['*'], 'blocked_users');
            $projects = Project::where('name', 'ILIKE', '%' . $search . '%')
            ->orWhere('description', 'ILIKE', '%' . $search . '%')
            ->paginate(10);
        } else {
            $users = Account::where('id', '!=', 0)->with('accountImage')->orderBy('id', 'asc')->paginate(10, ['*'], 'all_users');
            $blocked_users = Account::where('id', '!=', 0)->where('blocked', true)->with('accountImage')->orderBy('id', 'asc')->paginate(10, ['*'], 'blocked_users');
            $projects = Project::orderBy('id', 'asc')->paginate(10);
        }

        $users = $users ?? collect();
        $blocked_users = $blocked_users ?? collect();
        $projects = $projects ?? collect();
    
        return view('pages.admin', compact('users', 'search', 'projects', 'blocked_users'));
    }

    public function searchProjects(Request $request)
    {
        $search = $request->input('search', '');
        $projects = Project::where('name', 'ILIKE', '%' . $search . '%')
            ->orWhere('description', 'ILIKE', '%' . $search . '%')
            ->paginate(10);
            $users = $users ?? collect();
            $blocked_users = $blocked_users ?? collect();

        return view('pages.admin', compact('projects', 'users', 'blocked_users', 'search'));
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
        $search = $request->input('search', '');
        $projects = Project::where('name', 'ILIKE', '%' . $search . '%')
                        ->orWhere('description', 'ILIKE', '%' . $search . '%')
                        ->orderBy('id', 'asc')
                        ->get();

        return response()->json(['projects' => $projects]);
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

    public function listProjects(Request $request)
    {
        $search = $request->input('search', '');
        $projects = Project::query();

        if ($search) {
            $projects = $projects->where('name', 'ILIKE', '%' . $search . '%')
                                ->orWhere('description', 'ILIKE', '%' . $search . '%');
        }

        $projects = $projects->orderBy('id', 'asc')->paginate(10);

        return view('pages.admin', compact('projects', 'search'));
    }

    

}
