<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

use Illuminate\View\View;

use App\Models\Account;
use App\Models\Country;
use App\Models\City;

class RegisterController extends Controller
{
    /**
     * Display a register form.
     */
    public function showRegistrationForm(): View
    {   
        $countries = Country::all();
        return view('auth.register', compact('countries'));
    }

    /**
     * Register a new user.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'username' => 'required|string|min:8|max:250|unique:account,username',
            'name' => 'required|string|max:250',
            'email' => 'required|email|max:250|unique:account,email',
            'password' => 'required|string|min:8|confirmed',
            'workfield' => 'nullable|string|max:250',
            'city' => 'nullable|integer|exists:city,id',
        ]);
        if ($validator->fails()) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Invalid data.',
            ]);
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        Account::create([
            'username' => $request->username,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'workfield' => $request->workfield,
            'city' => $request->city,
            'admin' => false,
        ]);

        if (!Auth::check()){
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Not logged-in.',
            ]);
            return redirect('/login');
        }
        if (Auth::check()) {
            session()->flash('message', [
                'type' => 'success',
                'text' => 'User created successfully.',
            ]);
            return redirect('/admin');
        } else {
            $credentials = $request->only('email', 'password');
            Auth::attempt($credentials);
            $request->session()->regenerate();

            session()->flash('message', [
                'type' => 'success',
                'text' => 'Successfully registered and logged in.',
            ]);
            return redirect()->route('/projects')
                ->withSuccess('You have successfully registered & logged in!');
        }
        
    }
}
