@extends('layouts.app')

@section('content')
<script src="{{ asset('js/taskManagement.js') }}" defer></script>
<div class="header-bar">
    <a href="{{ route('projects') }}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Projects</h1></a>
</div>
    <section id="suggestions-page">
        <h1 class="page-title">Task Hub</h1>
        <div class="project-container">
            @include('partials.tasksPrioritization', ['assignedTasks' => $assignedTasks])
        </div>
    </section>
@endsection