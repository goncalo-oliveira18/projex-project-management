@extends('layouts.app')

@section('content')
    <section id="suggestions-page">
        <div class="header-bar">
            <a href="{{route('project.show', ['project' => $project->id])}}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Project Page</h1></a>
        </div>
        <div class="suggestions-container">
            <div class="suggestions-header">
                <h2>Project Suggestions</h2>
            </div>
            <div class="priority-slider-container">
                <label for="priority-slider" class="priority-label">Adjust Prioritization:</label>
                <input type="range" id="priority-slider" min="0" max="100" value="{{ $taskSortWeight }}" data-project-id="{{ $project->id }}">
                @csrf
                <div class="priority-indicator">
                    <span>Deadline Focus</span>
                    <span>Priority Focus</span>
                </div>
            </div>
            <div class="suggestions-details">
                @include('partials.tasksPrioritization', ['assignedTasks' => $assignedTasks])
            </div>
        </div>
    </section>
@endsection