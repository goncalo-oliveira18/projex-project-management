@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<script src={{ asset('js/register.js') }} defer></script>

<section id="edit-profile" class="edit-profile-page">
    <div class="header-bar">
        <a href="{{ route('account.show') }}" class="back-arrow"><i class="fas fa-arrow-left"></i></a>
        <h1>Profile Page</h1>
    </div>

    <div class="profile-tabs-container">
        <div class="profile-tabs">
            <button class="profile-tab-button active" data-tab="profile-details-form">Profile Details</button>
            <button class="profile-tab-button" data-tab="password-form">Change Password</button>
        </div>
    </div>

    <div class="profile-tab-content">
        <!-- Profile Details Form -->
        <form id="profile-details-form" class="active" method="POST" action="{{ route('account.update') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            {{ method_field('PUT') }}
            <div class="profile-photo-container">
                <div class="profile-photo">
                    @if(Auth::user()->accountImage)
                        <img src="{{ Auth::user()->accountImage->image }}" alt="Profile Picture">
                    @else
                        <img src="/assets/account/defaultUser.png" alt="Profile Picture">
                    @endif
                </div>
                <label class="edit-profile-upload-button" for="file-input">
                    <i class="fas fa-pencil-alt"></i>
                </label>
                <input id="file-input" type="file" name="account_image" accept="image/*" style="display: none;">
                @if ($errors->has('account_image'))
                    <span class="error" >{{ $errors->first('account_image') }}</span>
                @endif
                <p id="file-name" style="margin-top: 10px; font-size: 1rem; color: #333;">No file selected</p>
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
                    <option value="{{ $country->id }}" {{ old('country', $account->country ?? null) == $country->id ? 'selected' : '' }}>
                        {{ $country->name }}
                    </option>
                @endforeach
            </select>

            <label for="city">City</label>
            <select id="city" name="city" disabled>
                <option value="">Select a city</option>
            </select>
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

        <!-- Change Password Form -->
        <form id="password-form" method="POST" action="{{ route('account.update.password') }}">
            {{ csrf_field() }}
            {{ method_field('PUT') }}
            <div class="profile-photo-container">
                <div class="profile-photo">
                    @if(Auth::user()->accountImage)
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
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('.profile-tab-button');
        const forms = document.querySelectorAll('.profile-tab-content form');

        // Check for active tab from the server-side
        const activeTab = "{{ session('activeTab', 'profile-details-form') }}";

        tabs.forEach(tab => {
            tab.classList.remove('active');
            const targetForm = document.getElementById(tab.dataset.tab);
            if (tab.dataset.tab === activeTab) {
                tab.classList.add('active');
                targetForm.classList.add('active');
            } else {
                targetForm.classList.remove('active');
            }

            // Add event listeners for tab clicks
            tab.addEventListener('click', function () {
                tabs.forEach(t => t.classList.remove('active'));
                forms.forEach(form => form.classList.remove('active'));

                tab.classList.add('active');
                const activeForm = document.getElementById(tab.dataset.tab);
                activeForm.classList.add('active');
            });
        });
    });
    document.addEventListener("DOMContentLoaded", () => {
        const fileInput = document.getElementById('file-input');
        const fileNameDisplay = document.getElementById('file-name');

        // Add the 'change' event listener to the file input
        fileInput.addEventListener('change', () => {
            if (fileInput.files.length > 0) {
                fileNameDisplay.textContent = `Selected file: ${fileInput.files[0].name}`;
            } else {
                fileNameDisplay.textContent = ''; // Clear the display if no file is selected
            }
        });
    });
</script>
@endsection
