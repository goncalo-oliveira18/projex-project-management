@extends('layouts.app')
@section('title', 'Project Details')
@section('content')
<script type="text/javascript" src={{ url('js/search.js') }} defer></script>
<script src="{{ asset('js/modal.js') }}" defer></script>
<script src="{{ asset('js/taskSearch.js') }}" defer></script>
<script src="{{ asset('js/task.js') }}" defer></script>
<script src="{{ asset('js/deleteTasktable.js') }}" defer></script>
<script src="{{ asset('js/project.js') }}" defer></script>
@if ($isCoordinator || $project->create_tasktable_permission)
    <script type="text/javascript" src="{{ url('js/createTaskTable.js') }}" defer></script>
@endif

<div class="project-header-bar header-bar">
        <div class="left-section">
            <a href="{{ route('projects') }}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Projects</h1></a>
        </div>
        @include('partials.searchBar', [
        'formAction' => $tableView
            ? route('project.table.show', ['project' => $project->id])
            : route('project.show', ['project' => $project->id]),
        'placeholder' => 'Search tasks...',
        'search' => $search ?? '',
        'filters' => ['All Priorities', 'High', 'Medium', 'Low'],
        'currentFilter' => $filter ?? '',
        'resultsUrl' => route('task.search.ajax', ['project' => $project]),
        'results' => $taskTables->flatMap(fn($taskTable) => $taskTable->tasks->map(fn($task) => [
            'url' => '#',
            'name' => $task->name,
            'description' => $task->description,
        ])),
        ])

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
        @include('partials.taskPanel', compact("isMember", "project"))
    </div>
</div>


@endsection