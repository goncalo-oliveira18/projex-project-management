<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Invitation;
use App\Models\Project;
use App\Models\City;
use App\Models\Country;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    // Show the account page with all related data
    public function showAccountPage()
    {
        if(Auth::check()){
            $account = Auth::user(); 
            $notifications = $account->notifications;
            $invites = Invitation::where('account', $account->id)->get();
            $city = $account->city ? City::find($account->city) : null;
            $country = $city ? Country::find($city->country) : null;
            //ToDO create $defaultImage
            $accountImage = $account->accountImage ?? null;
            return view('pages.accountpage', compact('account', 'notifications', 'invites', 'accountImage', 'city', 'country'));
        }
        return view('pages.homepage');
    }
    // Show the edit account page
    public function showEditAccountPage()
    {
        if (Auth::check()) {
            $countries = Country::all();
            $account = Auth::user(); 

            $isAdminViewingFromAdmin = false;

            return view('pages.accountedit', compact('account', 'countries', 'isAdminViewingFromAdmin'));
        }

        return view('pages.homepage');
    }



    public function manageAccount($id)
    {
        $account = Account::findOrFail($id);
        $countries = Country::all();
        $isAdminViewingFromAdmin = true;

        $projects = collect();
        if (Auth::user()->admin) {
            $projects = Project::whereHas('members', function ($query) use ($id) {
                $query->where('account', $id);
            })
            ->with(['taskTables.tasks' => function ($query) use ($id) {
                $query->whereHas('accounts', function ($q) use ($id) {
                    $q->where('account.id', $id);
                });
            }])
            ->get();
        }

        return view('pages.accountedit', compact('account', 'projects', 'countries', 'isAdminViewingFromAdmin'));
    }


    // Update the account information
    public function update(Request $request, $id = null)
    {
        if (Auth::check()) {
            $account = Auth::user()->admin ? Account::findOrFail($id) : Auth::user();
    
            $request->validate([
                'username' => [
                    'required',
                    'string',
                    'max:250',
                    Rule::unique('account', 'username')->ignore($account->id),
                ],
                'name' => 'required|string|max:250',
                'email' => [
                    'required',
                    'email',
                    'max:250',
                    Rule::unique('account', 'email')->ignore($account->id),
                ],

                'current_password' => $request->password ? 'required|string' : 'nullable',
                'password' => 'nullable|string|min:8|confirmed', 
                'workfield' => 'nullable|string|max:250',
                'city' => 'nullable|integer|exists:city,id',
                'description' => 'nullable|string|max:255',
            ]);
    
            if ($request->password && !Hash::check($request->current_password, $account->password)) {
                return back()->withErrors(['current_password' => 'The current password is incorrect.']);
            }
    
            $account->update([
                'username' => $request->username,
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password ? bcrypt($request->password) : $account->password,
                'workfield' => $request->workfield,
                'city' => $request->city,
                'description' => $request->description,
            ]);

            if (Auth::user()->admin) {
                return redirect()->route('admin.users')->with('success', 'Account updated successfully!');
            }
        
            return redirect()->route('account.show')->with('success', 'Account updated successfully!');
        }
    
        return view('pages.homepage');
    }
    
    public function manage($id)
    {
        $user = Account::findOrFail($id);
        return view('pages.manageAccount', compact('user'));
    }


}
