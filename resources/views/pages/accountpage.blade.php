@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <section id="account-info" class="profile-page">

        <div class="profile-content">

            <div class="profile-details">
                <div class="profile-photo">
                    <div class="image-container">
                        @if(empty(Auth::user()->account_image))
                            <img src="/assets/account/defaultUser.png" class="round-photo" alt="Profile Picture">
                        @else
                            <img src="{{ Auth::user()->account_image }}" class="round-photo" alt="Profile Picture">
                        @endif
                    </div>
                </div>
                <div class="user-info">
                    <h2>{{ $account->name }} <span>{{ '@' . $account->username }}</span></h2>
                    <p>{{ $account->description }}</p>
                    <ul class="contact-info">
                        <li>Email: {{ $account->email }}</li>
                        <li>Location: {{ $city ? $city->name : 'No city' }}, {{ $country ? $country->name : 'No country' }}</li>
                        <li>Work field: {{ $account->workfield }}</li>
                    </ul>
                    <a href="/edit-account" class="edit-button">Edit</a>
                </div>
            </div>
        </div>
    </section>
@endsection
