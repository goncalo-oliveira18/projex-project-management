@extends('layouts.app')

@section('content')
<script src="{{ asset('js/taskManagement.js') }}" defer></script>

    <section id="suggestions-page">
        <div class="suggestions-container">
            <div class="suggestions-header">
                <h2>Project Suggestions</h2>
                <p class="page-description">This page helps you prioritize tasks for your project based on deadlines and priority levels. Adjust the slider to fine-tune task importance.</p>
            </div>
            <div class="suggestions-feedback">
                <h3>Suggestions</h3>
                <p id="suggestions-content">Adjust the slider to see recommendations for prioritizing tasks.</p>
            </div>
            <div class="priority-slider-container">
                <label for="priority-slider" class="priority-label">Adjust Prioritization:</label>
                <div class="priority-slider-wrapper">
                    <span class="priority-indicator">Deadline Focus</span>
                    <input type="range" id="priority-slider" min="0" max="100" value="{{ $taskSortWeight }}" data-project-id="{{ $project->id }}">
                    @csrf
                    <span class="priority-indicator">Priority Focus</span>
                </div>
            </div>
            <div class="suggestions-details">
                @include('partials.tasksPrioritization', ['assignedTasks' => $assignedTasks])
            </div>
        </div>
    </section>
@include('partials.sidebar', ['project' => $project, 'page' => 'suggestions'])
@endsection