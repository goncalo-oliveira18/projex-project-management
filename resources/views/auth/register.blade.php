@extends('layouts.app')

@section('content')
<div id="register-page">
    <div class="register-container">
        <div class="register-box">
            <h2 class="register-title">Register Your ProjeX Account</h2>
            <form method="POST" action="{{ Auth::check() && Auth::user()->admin ? route('admin.users') : route('register') }}">
                {{ csrf_field() }}

                <label for="username"class="form-label">Username</label>
                <input id="username" type="text" name="username" value="{{ old('name') }}" required autofocus>
                @if ($errors->has('username'))
                  <span class="form-error">
                      {{ $errors->first('username') }}
                  </span>
                @endif

                <label for="name"class="form-label">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
                @if ($errors->has('name'))
                  <span class="form-error">
                      {{ $errors->first('name') }}
                  </span>
                @endif

                <label for="email"class="form-label">E-Mail Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                @if ($errors->has('email'))
                  <span class="form-error">
                      {{ $errors->first('email') }}
                  </span>
                @endif

                <label for="password"class="form-label">Password</label>
                <input id="password" type="password" name="password" required>
                @if ($errors->has('password'))
                  <span class="form-error">
                      {{ $errors->first('password') }}
                  </span>
                @endif

                <label for="password-confirm"class="form-label">Confirm Password</label>
                <input id="password-confirm" type="password" name="password_confirmation" required>

                <label for="country"class="form-label">Country (Optional)</label>
                <select id="country" name="country">
                    <option value="">Select a country</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}" {{ old('country') == $country->id ? 'selected' : '' }}>
                            {{ $country->name }}
                        </option>
                    @endforeach
                </select>
                @if ($errors->has('country'))
                  <span class="form-error">
                      {{ $errors->first('country') }}
                  </span>
                @endif

                <label for="city"class="form-label">City</label>
                <select id="city" name="city" disabled>
                    <option value="">Select a city</option>
                </select>
                @if ($errors->has('city'))
                  <span class="form-error">
                      {{ $errors->first('city') }}
                  </span>
                @endif

                <label for="workfield"class="form-label">Workfield</label>
                <input id="workfield" type="text" name="workfield" value="{{ old('workfield') }}">
                @if ($errors->has('workfield'))
                  <span class="form-error">
                      {{ $errors->first('workfield') }}
                  </span>
                @endif

                <button type="submit" class="btn btn-primary">
                    {{ Auth::check() && Auth::user()->admin ? 'Add Account' : 'Register' }}
                </button>
                @if (!Auth::check())
                    <a class="btn btn-secondary" href="{{ route('login') }}">Login</a>
                @endif
                @if (Auth::check() && Auth::user()->admin)
                    <a class="btn btn-secondary" href="{{ route('admin.users') }}">Go back</a>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection
