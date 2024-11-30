@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')

<section id="edit-profile" class="edit-profile-page">
    @if ($isAdminViewingFromAdmin)
        <div class="header-bar">
            <a href="{{ route('admin.users') }}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Admin Page</h1></a>
        </div>
    @else
        <div class="header-bar">
            <a href="{{ route('account.show') }}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Profile Page</h1></a>
        </div>
   @endif
    @if ( !$isAdminViewingFromAdmin)
    <div id="profile-tabs-container">
        <div class="profile-tabs">
            <button class="profile-tab-button active" data-tab="profile-details-form">Profile Details</button>
            <button class="profile-tab-button" data-tab="password-form">Change Password</button>
        </div>
    </div>
    <div id="activeTab" data-active-tab="{{ session('activeTab', 'profile-details-form') }}"></div>
   @endif

    <div class="profile-tab-content">
        <!-- Profile Details Form -->
        <form id="profile-details-form" class="active" method="POST" action="{{ route('account.update') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            {{ method_field('PUT') }}

            @if(Auth::user()->admin)
                <input type="hidden" name="user_id" value="{{ $account->id }}">
            @endif
            <input type="hidden" id="user_country" value="{{ $account_country }}">
            <div class="profile-photo-container">
                <div class="profile-photo">
                    @if($account->accountImage && file_exists(public_path($account->accountImage->image)))
                        <img src="{{ $account->accountImage->image }}" alt="Profile Picture">
                    @else
                        <img src="/assets/account/defaultUser.png" alt="Profile Picture">
                    @endif
                </div>
                @if (!$isAdminViewingFromAdmin)
                    <label class="edit-profile-upload-button" for="file-input">
                        <i class="fas fa-pencil-alt"></i>
                    </label>
                    <input id="file-input" type="file" name="account_image" accept="image/*" style="display: none;">
                    @if ($errors->has('account_image'))
                        <span class="error" >{{ $errors->first('account_image') }}</span>
                    @endif
                    <p id="file-name" style="margin-top: 10px; font-size: 1rem; color: #333;">No file selected</p>
                @endif
            </div>
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $account->name) }}" required>
            @if ($errors->has('name'))
                    <span class="error" >{{ $errors->first('name') }}</span>
            @endif

            <label for="username">Username</label>
            <input id="username" type="text" name="username" value="{{ old('username', $account->username) }}" required>
            @if ($errors->has('username'))
                <span class="error" >{{ $errors->first('username') }}</span>
            @endif

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $account->email) }}" required>
            @if ($errors->has('email'))
                <span class="error" >{{ $errors->first('email') }}</span>
            @endif

            <label for="country">Country</label>
            <select id="country" name="country">
                <option value="">Select a country</option>
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}" {{ (string) old('country', $account_country ?? null) === (string) $country->id ? 'selected' : '' }}>
                        {{ $country->name }}
                    </option>

                @endforeach

            </select>
            <label for="city" class="form-label">City</label>
            <select id="city" name="city" disabled onchange="updateCityId()">
                <option value="">Select a city</option>
            </select>
            <input type="hidden" id="cityId" name="cityId" value="{{ $account_city}}">

        @if ($errors->has('city'))
                <span class="error" >{{ $errors->first('city') }}</span>
            @endif

            <label for="workfield">Work Field</label>
            <input id="workfield" type="text" name="workfield" value="{{ old('workfield', $account->workfield) }}">
            @if ($errors->has('workfield'))
                <span class="error" >{{ $errors->first('workfield') }}</span>
            @endif

            <button type="submit" class="profile-save-button">Save Changes</button>
        </form>

        @if(!$isAdminViewingFromAdmin)
        <!-- Change Password Form -->
        <form id="password-form" method="POST" action="{{ route('account.update.password') }}">
            {{ csrf_field() }}
            {{ method_field('PUT') }}
            <div class="profile-photo-container">
                <div class="profile-photo">
                    @if($account->accountImage && file_exists(public_path($account->accountImage->image)))
                        <img src="{{ Auth::user()->accountImage->image }}" alt="Profile Picture">
                    @else
                        <img src="/assets/account/defaultUser.png" alt="Profile Picture">
                    @endif
                </div>
            </div>

            <label for="current_password">Current Password</label>
            <input id="current_password" type="password" name="current_password" value="{{ old('current_password') }}" required>
            @if ($errors->has('current_password'))
                <span class="error" >{{ $errors->first('current_password') }}</span>
            @endif

            <label for="password">New Password</label>
            <input id="password" type="password" name="password" value="{{ old('password') }}" required>
            @if ($errors->has('password'))
                <span class="error" >{{ $errors->first('password') }}</span>
            @endif

            <label for="password_confirmation">Confirm New Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" value="{{ old('password_confirmation') }}" required>
            @if ($errors->has('password_confirmation'))
                <span class="error" >{{ $errors->first('password_confirmation') }}</span>
            @endif
            <button type="submit" class="profile-save-button">Update Password</button>
        </form>
        @endif
    </div>
</section>

@endsection
