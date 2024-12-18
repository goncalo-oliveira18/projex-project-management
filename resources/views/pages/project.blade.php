@extends('layouts.app')
@section('title', 'Project Details')
@section('content')
<script type="text/javascript" src={{ url('js/search.js') }} defer></script>
<script src="{{ asset('js/modal.js') }}" defer></script>
<script src="{{ asset('js/taskSearch.js') }}" defer></script>
<script src="{{ asset('js/task.js') }}" defer></script>
<script src="{{ asset('js/project.js') }}" defer></script>
<script src="{{ asset('js/deleteTasktable.js') }}" defer></script>

@if ($isCoordinator)
    <script type="text/javascript" src="{{ url('js/createTaskTable.js') }}" defer></script>
@endif

<div class="search-header-bar header-bar">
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
    <script src="{{asset('js/taskManagement.js') }}" defer></script>

    @include('partials.sidebar', ['project' => $project, 'page' => 'projectTable'])
    @include('partials.projectTableView')

    <div class="task-modal">
        @include('partials.taskPanel', compact("isMember", "project"))
    </div>
@else
    @include('partials.sidebar', ['project' => $project, 'page' => 'project'])
    <div id ="main-content" class="project-details">
        @include('partials.taskTables')
        <div class="task-modal">
            @include('partials.taskPanel', compact("isMember", "project"))
        </div>
    </div>
    <div id="right-side-bar">
    <div id="right-sidebar-toggle" onclick="toggleRightSidebar()">
        <i class="fa fa-chevron-right" id="toggle-icon"></i>
    </div>
    <div id="right-sidebar-content">
    @php
        // Verifica se há algum componente com RightUp ou RightDown
        $hasRightComponents = $association->contains(function ($item) {
            return in_array('RightUp', [$item['forum_component'], $item['members_component'], $item['analytics_component'], $item['productivity_component']]) ||
                   in_array('RightDown', [$item['forum_component'], $item['members_component'], $item['analytics_component'], $item['productivity_component']]);
        });
    @endphp
    @if ($hasRightComponents)
    @foreach ($association as $item)
        @if ($item['forum_component'] === 'RightUp' )
            <!-- Forum Section -->
            @include('partials.forumMessagesComponent', ['project' => $project, 'forumMessages' => $forumMessages])

        @endif

        @if ($item['members_component'] === 'RightUp' )
            <!-- Project Members Section -->
            @include('partials.membersComponent', ['project' => $project, 'projectMembers' => $projectMembers])
        @endif

        @if ($item['analytics_component'] === 'RightUp' )
            <!-- Analytics Section -->
            <div class="members-section">
                <a href="{{ route('project.timeline', ['project' => $project->id]) }}" class="view-all-link">History</a>
                @include('partials.analyticsComponent', compact('projectEvents', 'project'))
            </div>
        @endif

        @if ($item['productivity_component'] === 'RightUp' )
            <!-- Productivity Section -->
            <div class="members-section">
                <a href="{{ route('project.table.show', ['project' => $project->id]) }}" class="view-all-link">Productivity</a>
                @include('partials.productivityComponent', compact('projectEvents', 'project'))
            </div>
        @endif
        @endforeach
        @foreach ($association as $item)
            @if ($item['forum_component'] === 'RightDown')
                <!-- Forum Section -->
                @include('partials.forumMessagesComponent', ['project' => $project, 'forumMessages' => $forumMessages])

            @endif

            @if ($item['members_component'] === 'RightDown')
                <!-- Project Members Section -->
                @include('partials.membersComponent', ['project' => $project, 'projectMembers' => $projectMembers])
            @endif

            @if ($item['analytics_component'] === 'RightDown')
                <!-- Analytics Section -->
                <div class="members-section">
                    <a href="{{ route('project.timeline', ['project' => $project->id]) }}" class="view-all-link">History</a>
                    @include('partials.analyticsComponent', compact('projectEvents', 'project'))
                </div>
            @endif

            @if ($item['productivity_component'] === 'RightDown')
                <!-- Productivity Section -->
                <div class="members-section">
                    <a href="{{ route('project.table.show', ['project' => $project->id]) }}" class="view-all-link">Productivity</a>
                    @include('partials.productivityComponent', ['assignedTasks' => $assignedTasks])
                </div>
            @endif
        @endforeach
        @else
        
        @include('partials.forumMessagesComponent', ['project' => $project, 'forumMessages' => $forumMessages])

        @include('partials.membersComponent', ['project' => $project, 'projectMembers' => $projectMembers])

        
    @endif
    </div>

</div>
@endif




@endsection

<script>
    function toggleRightSidebar() {
        const sidebar = document.getElementById('right-side-bar');
        const toggleIcon = document.getElementById('toggle-icon');
        const mainContent = document.getElementById('main-content');

        // Adiciona/remove a classe 'closed'
        sidebar.classList.toggle('closed');

        // Ajusta a seta com base no estado
        if (sidebar.classList.contains('closed')) {
            mainContent.style.marginRight = '5rem';
            toggleIcon.classList.remove('fa-chevron-right');
            toggleIcon.classList.add('fa-chevron-left');
        } else {
            mainContent.style.marginRight = '20rem';
            toggleIcon.classList.remove('fa-chevron-left');
            toggleIcon.classList.add('fa-chevron-right');
        }
    }
</script>
