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



    <a href="{{ route('taskTables.show', ['project' => $project->id]) }}">Full Page</a>
    <iframe src="{{ route('taskTables.show', ['project' => $project->id]) }}" style="width:100%; border:none; height:400px;"></iframe>



    <a href="{{ route('projects') }}">Back to Projects</a>
</div>

@endsection
