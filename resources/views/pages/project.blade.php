@extends('layouts.app')
@section('title', 'Project Details')
@section('content')
<script type="text/javascript" src={{ url('js/search.js') }} defer></script>
<script src="{{ asset('js/modal.js') }}" defer></script>
<script src="{{ asset('js/taskSearch.js') }}" defer></script>
<script src="{{ asset('js/task.js') }}" defer></script>
@if ($isCoordinator)
    <script type="text/javascript" src="{{ url('js/createTaskTable.js') }}" defer></script>
@endif

<div class="project-header-bar header-bar">
        <div class="left-section">
            <a href="{{ route('projects') }}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Projects</h1></a>
        </div>
        <section class ="searchBox">
            <form id="search-form" action="{{ route('project.show', ['project' => $project->id]) }}" method="GET">
                <div class="search-container">
                    <input
                            type="text"
                            id="search-input"
                            class="search"
                            name="search"
                            value="{{ $search ?? '' }}"
                            placeholder="Search tasks..."
                            autocomplete="off"
                            style="padding-right: 30px;"
                    >
                    <i
                            class="fa fa-times-circle clear-icon"
                            id="clear-input"
                            style="display: {{ $search ? 'block' : 'none' }};">
                    </i>
                </div>
                <div class="filter-dropdown">
                    <i id="filter-btn" class="fas fa-filter"></i>
                    <select id="filter-select" name="filter" style="display: none;">
                        <option value="">All Priorities</option>
                        <option value="High" {{ $filter === 'High' ? 'selected' : '' }}>High</option>
                        <option value="Medium" {{ $filter === 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="Low" {{ $filter === 'Low' ? 'selected' : '' }}>Low</option>
                    </select>
                </div>

            </form>
            <ol id="results-container" data-url="{{ route('task.search.ajax', ['project' => $project]) }}">
                @if ($search && ($taskTables->isEmpty() || $taskTables->every(fn($taskTable) => $taskTable->tasks->isEmpty())))
                    <p>No results found for "{{ $search }}".</p>
                @elseif ($search)
                    @foreach ($taskTables as $taskTable)
                        @foreach ($taskTable->tasks as $task)
                            <li class="search-result">
                                <a href="#" class="task-link" data-id="{{ $task->id }}">
                                    <p class="result-name">{{ $task->name }}</p>
                                    <p class="result-description">{{ $task->description }}</p>
                                </a>
                            </li>
                        @endforeach
                    @endforeach
                @endif
            </ol>
        </section>
        <div class="button-container">
            <a href="{{ route('projectMembers.show', ['project' => $project->id]) }}" class="btn-manage-members">Project Members</a>
            
            @if ($isCoordinator)
                <form action="{{ route('projects.toggleArchive', ['project' => $project->id]) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn-manage-members"
                            onclick="return confirm('Are you sure you want to {{ $project->archived ? 'unarchive' : 'archive' }} this project?')">
                        {{ $project->archived ? 'Unarchive Project' : 'Archive Project' }}
                    </button>
                </form>

            @endif
        </div>


</div>
@include('partials.sidebar', ['project' => $project, 'page' => 'project'])
<div class="project-details">
    @include('partials.taskTables', ['taskTables' => $taskTables, 'isMember' => $isMember])
</div>


@endsection