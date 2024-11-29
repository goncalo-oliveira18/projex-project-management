@extends('layouts.app')

@section('content')
<div class="forgot-password-box">
    <h2 class="forgot-password-title">Request a password reset email</h2>
    <form method="POST" action="{{ url('/forgot-password') }}" class="forgot-password-form">
        {{ csrf_field() }}

        <div class="form-group">
            <label for="username_email" class="form-label">Username or E-mail</label>
            <input id="username_email" type="text" name="username/email" value="{{ old('username/email') }}" class="form-input" required autofocus>
            @if ($errors->has('username/email'))
                <span class="form-error">{{ $errors->first('username/email') }}</span>
            @endif
        </div>

        <button type="submit" class="forgot-password-button">Send email</button>

        @if (session('success'))
            <p class="form-success">{{ session('success') }}</p>
        @endif
    </form>
</div>
@endsection
