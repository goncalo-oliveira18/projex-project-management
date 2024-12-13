@extends('layouts.app')
@section('title', 'Project Details')
@section('content')
<script type="text/javascript" src={{ url('js/search.js') }} defer></script>
<script src="{{ asset('js/modal.js') }}" defer></script>
<script src="{{ asset('js/taskSearch.js') }}" defer></script>
<script src="{{ asset('js/task.js') }}" defer></script>
<script src="{{ asset('js/deleteTasktable.js') }}" defer></script>
@if ($isCoordinator || $project->create_tasktable_permission)
    <script type="text/javascript" src="{{ url('js/createTaskTable.js') }}" defer></script>
@endif

<div class="project-header-bar header-bar">
        <div class="left-section">
            <a href="{{ route('projects') }}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Projects</h1></a>
        </div>
            <section class ="searchBox searchTasks">
                <form id="search-form"
                      action="{{ $tableView ? route('project.table.show', ['project' => $project->id]) : route('project.show', ['project' => $project->id]) }}"
                      method="GET">
                    <div class="search-form-container">
                        <div class="search-container">
                            <input
                                type="text"
                                id="search-input"
                                class="search"
                                name="search"
                                value="{{ $search ?? '' }}"
                                placeholder="Search tasks..."
                                autocomplete="off"
                            >
                            <i
                                class="fa fa-times-circle clear-icon"
                                id="clear-input"
                                style="display: {{ $search ? 'block' : 'none' }};">
                            </i>
                        </div>
                        @php
                            $priorities = ['High', 'Medium', 'Low'];
                            $currentFilter = $filter ?? ''; // Current filter
                            $options = array_merge(
                                ['All Priorities'], // "All Priorities" always on top
                                $currentFilter ? array_diff([$currentFilter], ['All Priorities']) : [],
                                array_diff($priorities, [$currentFilter])
                            );
                        @endphp


                        <div class="filter-dropdown">
                            <select id="filter-select" name="filter">
                                @foreach ($options as $option)
                                    <option
                                        value="{{ $option === 'All Priorities' ? '' : $option }}"
                                        {{ $currentFilter === $option || ($option === 'All Priorities' && !$currentFilter) ? 'selected' : '' }}
                                    >
                                        {{ $option }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
                <!-- Display the search query if it is not empty -->
                @if (!empty($search))
                    <div class="search-query-display">
                        <p>Showing results for: <strong>{{ $search }}</strong></p>
                    </div>
                @endif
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


</div>
@if($tableView)
    @include('partials.sidebar', ['project' => $project, 'page' => 'projectTable'])
@else
    @include('partials.sidebar', ['project' => $project, 'page' => 'project'])
@endif
<div class="project-details">
    @if($tableView)
        @include('partials.projectTableView', ['taskTables' => $taskTables])
    @else
        @include('partials.taskTables', ['taskTables' => $taskTables, 'isMember' => $isMember])
    @endif
    <div class="task-modal">
        @include('partials.taskPanel', compact("isMember"))
    </div>
</div>


@endsection