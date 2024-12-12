@extends('layouts.app')

@section('content')
<script src="{{ asset('js/taskManagement.js') }}" defer></script>

    <section id="suggestions-page">
        <div class="suggestions-container">
            <div class="header-bar">
                <a href="{{ route('account.show') }}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Profile Page</h1></a>
            </div>
            <div class="suggestions-header">
                <h2>Task Hub</h2>
            </div>
            <div class="suggestions-details">
                @include('partials.tasksPrioritization', ['assignedTasks' => $assignedTasks])
            </div>
        </div>
    </section>
@endsection