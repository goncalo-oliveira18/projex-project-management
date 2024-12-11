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


</div>
@include('partials.sidebar', ['project' => $project, 'page' => 'project'])
<div class="project-details">
    @include('partials.taskTables', ['taskTables' => $taskTables, 'isMember' => $isMember])
</div>

<div id="right-side-bar">
    @php
        // Verifica se há algum componente com RightUp ou RightDown
        $hasRightComponents = $association->contains(function ($item) {
            return in_array('RightUp', [$item['forum_component'], $item['members_component'], $item['analytics_component'], $item['productivity_component']]) ||
                   in_array('RightDown', [$item['forum_component'], $item['members_component'], $item['analytics_component'], $item['productivity_component']]);
        });
    @endphp
    @if ($hasRightComponents)
    @foreach ($association as $item)
        @if ($item['forum_component'] === 'RightUp' || $item['forum_component'] === 'RightDown')
            <!-- Forum Section -->
            <div class="forum-section">
                <h3>Forum Messages</h3>
                <div class="forum-messages">
                    @foreach ($forumMessages as $message)
                        <div class="forum-message">
                            <p><strong>{{ $message->getAccount->name }}:</strong> {{ $message->content }}</p>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('project.forum', ['project' => $project->id]) }}" class="view-all-link">View All Messages</a>
            </div>
        @endif

        @if ($item['members_component'] === 'RightUp' || $item['members_component'] === 'RightDown')
            <!-- Project Members Section -->
            <div class="members-section">
                <h3>Project Members</h3>
                <div class="members-list">
                    @foreach ($projectMembers as $member)
                        <div class="member-item">
                            <img src="{{ $member->accountImage->image ?? '/assets/account/defaultUser.png' }}" alt="{{ $member->name }}" class="member-photo">
                            <p class="member-name">{{ $member->name }}</p>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('projectMembers.show', ['project' => $project->id]) }}" class="view-all-link">View All Members</a>
            </div>
        @endif

        @if ($item['analytics_component'] === 'RightUp' || $item['analytics_component'] === 'RightDown')
            <!-- Project Members Section -->
            <div class="members-section">
                <h3>Analytics</h3>
               
            </div>
        @endif

        @if ($item['productivity_component'] === 'RightUp' || $item['productivity_component'] === 'RightDown')
            <!-- Project Members Section -->
            <div class="members-section">
                <h3>Productivity</h3>
               
            </div>
        @endif
    @endforeach
    @else
    <div class="forum-section">
            <h3>Forum Messages</h3>
            <div class="forum-messages">
                @foreach ($forumMessages as $message)
                    <div class="forum-message">
                        <p><strong>{{ $message->getAccount->name }}:</strong> {{ $message->content }}</p>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('project.forum', ['project' => $project->id]) }}" class="view-all-link">View All Messages</a>
        </div>

        <div class="members-section">
            <h3>Project Members</h3>
            <div class="members-list">
                @foreach ($projectMembers as $member)
                    <div class="member-item">
                        <img src="{{ $member->accountImage->image ?? '/assets/account/defaultUser.png' }}" alt="{{ $member->name }}" class="member-photo">
                        <p class="member-name">{{ $member->name }}</p>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('projectMembers.show', ['project' => $project->id]) }}" class="view-all-link">View All Members</a>
        </div>
    @endif

</div>



@endsection