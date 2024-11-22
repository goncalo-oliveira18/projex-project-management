@extends('layouts.app')

@section('content')
<div id="login-page" class="login-container">
    <div class="login-box">
        <h2 class="login-title">Login to your ProjeX account</h2>
        <form method="POST" action="{{ route('login') }}" class="login-form">
            {{ csrf_field() }}

            <div class="form-group">
                <label for="username_email" class="form-label">Username or E-mail</label>
                <input id="username_email" type="text" name="username/email" value="{{ old('username/email') }}" class="form-input" required autofocus>
                @if ($errors->has('username/email'))
                    <span class="form-error">{{ $errors->first('username/email') }}</span>
                @endif
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password" class="form-input" required>
                @if ($errors->has('password'))
                    <span class="form-error">{{ $errors->first('password') }}</span>
                @endif
            </div>

            <div class="form-group">
                <label class="form-checkbox">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Remember Me
                </label>
            </div>

            <button type="submit" class="login-button">Login</button>
            <a href="{{ route('register') }}" class="signup-button">Sign Up</a>

            @if (session('success'))
                <p class="form-success">{{ session('success') }}</p>
            @endif
        </form>
    </div>
</div>
@endsection
