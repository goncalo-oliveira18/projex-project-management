@extends('layouts.app')
@section('title', 'Project Details')
@section('content')

<div class="project-details">
    <h1>{{ $project->name }}</h1>
    <p><strong>Description:</strong> {{ $project->description }}</p>

    @if ($project->coordinator)
        <p><strong>Coordinator:</strong> {{ $project->coordinator->name }}</p>
    @endif

    <h3>Members:</h3>
    <ul>
        @foreach ($project->members as $member)
            <li>
                <strong>{{ $member->name }}</strong>
                
                @if ($member->id == $user->id)
                    <ul>
                        <li><strong>Forum Component:</strong> {{ $member->pivot->forum_component }}</li>
                        <li><strong>Analytics Component:</strong> {{ $member->pivot->analytics_component }}</li>
                        <li><strong>Members Component:</strong> {{ $member->pivot->members_component }}</li>
                        <li><strong>Productivity Component:</strong> {{ $member->pivot->productivity_component }}</li>
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>



    <h3>Task Tables:</h3>

    @forelse ($project->taskTables as $taskTable)
        <div class="taskTable">
            <h4>{{ $taskTable->name }}</h4>

            <table>
                <thead>
                <tr>
                    <th>Task Name</th>
                    <th>Description</th>

                    <th>Start Date</th>
                    <th>Finish Date</th>
                    <th>Position</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($taskTable->tasks as $task)
                    <tr>
                        <td>{{ $task->name }}</td>
                        <td>{{ $task->description }}</td>

                        <td>{{ $task->start_date}}</td>
                        <td>{{ $task->finish_date}}</td>
                        <td>{{ $task->position}}</td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No tasks available in this table.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    @empty
        <p>No task tables available for this project.</p>
    @endforelse






    <a href="{{ route('projects') }}">Back to Projects</a>
</div>

@endsection
