<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\View\View;

use App\Models\Account;

class RegisterController extends Controller
{
    /**
     * Display a login form.
     */
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    /**
     * Register a new user.
     */
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:250|unique:account,username',
            'name' => 'required|string|max:250',
            'email' => 'required|email|max:250|unique:account,email',
            'password' => 'required|string|min:8|confirmed',
            'workfield' => 'nullable|string|max:250',
            'city' => 'nullable|integer|exists:city,id', // Ensure 'city' exists in the 'city' table
        ]);

        Account::create([
            'username' => $request->username,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'workfield' => $request->workfield,
            'city' => $request->city,
        ]);

        $credentials = $request->only('email', 'password');
        Auth::attempt($credentials);
        $request->session()->regenerate();
        return redirect()->route('cards')
            ->withSuccess('You have successfully registered & logged in!');
    }
}
