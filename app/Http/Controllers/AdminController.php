<?php

namespace App\Http\Controllers;
use App\Models\Account;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //para admin
    public function listUsers()
    {
        $users = Account::orderBy('id', 'asc')->paginate(10);
        return view('pages.admin', compact('users'));
    }

    public function delete($id)
    {
        $user = Account::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully.');
    }

    public function blockAccount($id)
    {
        $user = Account::findOrFail($id);

        $user->blocked = !$user->blocked;
        $user->save();

        $message = $user->is_blocked ? 'User blocked successfully.' : 'User unblocked successfully.';

        return redirect()->back()->with('success', $message);
    }

}
