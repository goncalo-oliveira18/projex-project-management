<?php
 
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

use Illuminate\View\View;

class LoginController extends Controller
{

    public function mainPage()
    {
        return view('pages.mainPage');
    }
    /**
     * Display a login form.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            session()->flash('message', [
                'type' => 'success',
                'text' => 'Logged in successfully.',
            ]);
            return redirect('/projects');
        } else {
            return view('auth.login');
        }
    }

    /**
     * Handle an authentication attempt.
     */
    public function authenticate(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(),[
            'username/email' => ['required', 'string'],
            'password' => ['required'],
        ]);
        if ($validator->fails()) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Invalid credentials.',
            ]);
            return back()
                ->withErrors($validator)
                ->withInput();
        }
        $credentials = $request->validate([
            'username/email' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $loginField = filter_var($credentials['username/email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
 
        if (Auth::attempt([$loginField => $credentials['username/email'], 'password' => $credentials['password']], $request->filled('remember'))) {
            $request->session()->regenerate();

            session()->flash('message', [
                'type' => 'success',
                'text' => 'Logged in successfully.',
            ]);
            return redirect()->intended('/projects');
        }

        session()->flash('message', [
            'type' => 'error',
            'text' => 'The provided credentials do not match our records.',
        ]);
        return back()->withErrors([
            'username/email' => 'The provided credentials do not match our records.',
        ])->onlyInput('username/email');
    }

    /**
     * Log out the user from application.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        session()->flash('message', [
            'type' => 'success',
            'text' => 'Logged out successfully!',
        ]);
        return redirect()->route('main.page')
            ->withSuccess('You have logged out successfully!');
    } 
}
