<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Invitation;
use App\Models\Project;
use App\Models\City;
use App\Models\Country;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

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
        if(Auth::check()){
            $account = Auth::user(); 
            return view('account.edit', compact('account'));
        }
        return view('pages.homepage');
    }

    // Update the account information
    public function updateAccount(Request $request)
    {
        if(Auth::check()){
            $request->validate([
                'username' => 'required|string|max:250|unique:account,username',
                'name' => 'required|string|max:250',
                'email' => 'required|email|max:250|unique:account,email',
                'password' => 'required|string|min:8|confirmed',
                'workfield' => 'nullable|string|max:250',
                'city' => 'nullable|integer|exists:city,id',
            ]);

            $account = Auth::user();

            $account->update([
                'username' => $request->username,
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password ? bcrypt($request->password) : $account->password,
                'workfield' => $request->workfield,
                'city' => $request->city,
            ]);

            return view('pages.accountPage');
        }
        return view('pages.homepage');
    }

}
