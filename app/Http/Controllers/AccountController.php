<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Invitation;
use App\Models\Project;
use App\Models\City;
use App\Models\Country;
use App\Models\AccountImage;
use Illuminate\Support\Facades\Validator;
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
            $invitations = $account->invitations()->where('accepted', false)->get();
            $city = $account->city ? City::find($account->city) : null;
            $country = $city ? Country::find($city->country) : null;
            $accountImage = $account->accountImage ?? null;
            return view('pages.accountpage', compact('account', 'accountImage', 'city', 'country', 'invitations'));
        }
        return view('pages.mainPage');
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

        return view('pages.mainPage');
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
    public function update(Request $request)
    {
        if(Auth::check()){
            if (Auth::user()->admin) {
                $userId = $request->input('user_id');
                $account = Account::findOrFail($userId);
            }
            else{
                $account = Auth::user();
            }

            $request->validate([
                'username' => [
                    'required',
                    'string',
                    'min:8',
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
                'workfield' => 'nullable|string|max:250',
                'city' => 'nullable|integer|exists:city,id',
                'description' => 'nullable|string|max:255',
                'account_image' => 'nullable|mimes:png'
            ]);


        if ($request->hasFile('account_image')) {
            if ($account->accountImage) {
                $oldImagePath = $account->accountImage->image;
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath); 
                }
                else{
                }
                $accountImage = $account->accountImage; 
            } else {
                $accountImage = new AccountImage();
            }
            $image = $request->file('account_image');
            $imageName = uniqid() . '.png'; 
            $image->move(public_path('assets/account'), $imageName);
            $accountImage->image = '/assets/account/' . $imageName;
            $accountImage->save(); 

            $account->account_image_id = $accountImage->id;
        }


            $account->update([
                'username' => $request->username,
                'name' => $request->name,
                'email' => $request->email,
                'workfield' => $request->workfield,
                'city' => $request->city,
                'description' => $request->description,
            ]);


            if(Auth::user()->admin && (Auth::user()->id != $userId)){
                return redirect('/admin');
            }
            else{
                return redirect()->route('account.show')->with('success', 'Account updated successfully!');
            }
        }

        return view('pages.mainPage');
    }
    
    public function updatePassword(Request $request)
    {
        if (Auth::check()) {
            $account = Auth::user();
    
            $validator = Validator::make($request->all(),
                [
                    'current_password' => 'required|string|min:8',
                    'password' => 'required|string|min:8|confirmed', 
                ],
                [
                    'current_password.min' => 'The current password must be at least 8 characters.',
                    'password.min' => 'The new password must be at least 8 characters.',
                    'password.confirmed' => 'The new password confirmation does not match.',
                ]
            );
            if ($validator->fails()) {
                return back()
                    ->withErrors($validator) 
                    ->withInput()
                    ->with('activeTab', 'password-form');
            }
            if (!Hash::check($request->current_password, $account->password)) {
                return back()
                    ->withErrors(['current_password' => 'The current password is incorrect.'])
                    ->with('activeTab', 'password-form');
            }
    
            $account->update([
                'password' => bcrypt($request->password),
            ]);
    
            return redirect()->route('account.show')->with('success', 'Account password updated successfully!');
        }
    
        return view('pages.mainPage');
    }
    
    
    
    public function manage($id)
    {
        $user = Account::findOrFail($id);
        return view('pages.manageAccount', compact('user'));
    }


}
