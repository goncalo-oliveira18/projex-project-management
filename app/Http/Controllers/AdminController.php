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
            $users =  Account::where(function ($query) use ($search) {
                                $query->where('name', 'ILIKE', '%' . $search . '%');
                                    //->orWhere('email', 'ILIKE', '%' . $search . '%')
                                    //->orWhere('username', 'ILIKE', '%' . $search . '%');
                            })
                            ->with('accountImage')
                            ->paginate(10);
            $blocked_users =  Account::where('blocked', true)
                                ->where(function ($query) use ($search) {
                                    $query->where('name', 'ILIKE', '%' . $search . '%');
                                        //->orWhere('email', 'ILIKE', '%' . $search . '%')
                                        //->orWhere('username', 'ILIKE', '%' . $search . '%');
                                })
                                ->with('accountImage')
                                ->paginate(10);
        } else {
            $users = Account::with('accountImage')->orderBy('id', 'asc')->paginate(10);
            $blocked_users = Account::where('blocked', true)->with('accountImage')->orderBy('id', 'asc')->paginate(10);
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
            $users = Account::where('name', 'ILIKE', '%' . $search . '%')
                            ->orWhere('email', 'ILIKE', '%' . $search . '%')
                            ->orderBy('name', 'asc') // Ordena por nome
                            ->get();
            return response()->json(['users' => $users]);
        }
    }


    public function delete($id)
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
        $user->delete();

        session()->flash('message', [
            'type' => 'success',
            'text' => 'User deleted successfully.',
        ]);
        return redirect()->back()->with('success', 'User deleted successfully.');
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
        $user->delete();

        $user->blocked = !$user->blocked;
        $user->save();

        if ($user->is_blocked) {
            session()->flash('message', [
                'type' => 'success',
                'text' => 'User blocked successfully.',
            ]);
        }
        else {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'User unblocked successfully.',
            ]);
        }

        $message = $user->is_blocked ? 'User blocked successfully.' : 'User unblocked successfully.';

        return redirect()->back()->with('success', $message);
    }

}
