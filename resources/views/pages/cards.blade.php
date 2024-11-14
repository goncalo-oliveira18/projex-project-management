@extends('layouts.app')

@section('title', 'Cards')

@section('content')
    <section id="user-info">
        <h1>User Information</h1>
        
        <div class="user-details">
            <p><strong>Username:</strong> {{ $user->username }}</p>
            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Workfield:</strong> {{ $user->workfield }}</p>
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
