<?php

namespace App\Http\Controllers;
use App\Models\Account;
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
        } else {
            $users = Account::where('id', '!=', 0)->with('accountImage')->orderBy('id', 'asc')->paginate(10, ['*'], 'all_users');
            $blocked_users = Account::where('id', '!=', 0)->where('blocked', true)->with('accountImage')->orderBy('id', 'asc')->paginate(10, ['*'], 'blocked_users');
        }
    
        return view('pages.admin', compact('users', 'search', 'blocked_users'));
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
