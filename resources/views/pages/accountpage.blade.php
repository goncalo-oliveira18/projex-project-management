@extends('layouts.app')

@section('title', 'Cards')

@section('content')
    <section id="account-info">
        <h1>Account Information</h1>
        <div class ="account-photo">
            <div class="image-container">
                @if(empty(Auth::user()->account_image))
                    <img src = "/assets/account/defaultUser.png" class = "roundPhoto" alt = "Account Profile Picture">
                @else
                    <img src = "/assets/account/defaultUser.png" class = "roundPhoto" alt = "Account Profile Picture">
                @endif
            </div>
        </div>
        <div class="user-details">
            <p><strong>Username:</strong> {{ $account->username }}</p>
            <p><strong>Name:</strong> {{ $account->name }}</p>
            <p><strong>Email:</strong> {{ $account->email }}</p>
            <p><strong>Workfield:</strong> {{ $account->workfield }}</p>
            <p><strong>City:</strong> {{ $city ? $city->name : 'No city' }}</p> 
            <p><strong>Country:</strong> {{ $country ? $country->name : 'No country' }}</p> 
        </div>
    </section>

    <section id="cards">
        <article class="card">
            <form class="new_card">
                <input type="text" name="name" placeholder="new card">
            </form>
        </article>
    </section>
@endsection
