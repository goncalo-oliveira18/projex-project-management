@extends('layouts.app')

@section('content')
<div class="form-box">
    <h2 class="form-title">Request a password reset email</h2>
    <form method="POST" action="{{ url('/forgot-password') }}">
        {{ csrf_field() }}

        <div class="form-group">
            <label for="username_email">Username or E-mail</label>
            <input id="username_email" type="text" name="username/email" value="{{ old('username/email') }}" required autofocus>
            @if ($errors->has('username/email'))
                <span class="form-error">{{ $errors->first('username/email') }}</span>
            @endif
        </div>

        <button type="submit">Send email</button>
        <a class="btn" href="{{ route('login') }}">Go back</a>

        @if (session('success'))
            <p class="form-success">{{ session('success') }}</p>
        @endif
    </form>
</div>
@endsection
