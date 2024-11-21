@extends('layouts.app')

@section('content')
<script src={{ asset('js/register.js') }} defer></script>

<form method="POST" action="{{ Auth::check() && Auth::user()->admin ? route('admin.users') : route('register') }}">
    {{ csrf_field() }}

    <label for="username">Username</label>
    <input id="username" type="text" name="username" value="{{ old('name') }}" required autofocus>
    @if ($errors->has('username'))
      <span class="error">
          {{ $errors->first('username') }}
      </span>
    @endif

    <label for="name">Name</label>
    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
    @if ($errors->has('name'))
      <span class="error">
          {{ $errors->first('name') }}
      </span>
    @endif

    <label for="email">E-Mail Address</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
    @if ($errors->has('email'))
      <span class="error">
          {{ $errors->first('email') }}hashed_password_2
      </span>
    @endif

    <label for="password">Password</label>
    <input id="password" type="password" name="password" required>
    @if ($errors->has('password'))
      <span class="error">
          {{ $errors->first('password') }}
      </span>
    @endif

    <label for="password-confirm">Confirm Password</label>
    <input id="password-confirm" type="password" name="password_confirmation" required>

    <label for="country">Country (Optional)</label>
    <select id="country" name="country">
        <option value="">Select a country</option>
        @foreach ($countries as $country)
            <option value="{{ $country->id }}" {{ old('country') == $country->id ? 'selected' : '' }}>
                {{ $country->name }}
            </option>
        @endforeach
    </select>
    @if ($errors->has('country'))
      <span class="error">
          {{ $errors->first('country') }}
      </span>
    @endif
     <!-- City Dropdown (Initially Empty) -->
     <label for="city">City</label>
    <select id="city" name="city" disabled>
        <option value="">Select a city</option>
    </select>
    @if ($errors->has('city'))
      <span class="error">
          {{ $errors->first('city') }}
      </span>
    @endif

    <label for="workfield">Workfield</label>
    <input id="workfield" type="text" name="workfield" value="{{ old('workfield') }}">
    @if ($errors->has('workfield'))
      <span class="error">
          {{ $errors->first('workfield') }}
      </span>
    @endif

    <button type="submit">
        {{ Auth::check() && Auth::user()->admin ? 'Add Account' : 'Register' }}
    </button>
    @if (!Auth::check())
        <a class="button button-outline" href="{{ route('login') }}">Login</a>
    @endif
    @if (Auth::check() && Auth::user()->admin)
        <a class="button button-outline" href="{{ route('admin.users') }}">Go back</a>
    @endif
</form>

@endsection