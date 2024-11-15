@extends('layouts.app')
@section('title', 'Projects')
@section('content')

<div id="all-projects">

    @if (count($favouriteProjects) > 0)
            <h2>Your Favourite Projects</h2>
            @foreach($favouriteProjects as $project)
                <a href="/project/{{ $project->id }}"> 
                    <div class="project-icon" data-id="{{ $project->id }}">
                        <h5 class="noselect">{{ $project->name }}</h5>
                    </div>
                </a>
            @endforeach
        @else
            <h2>Currently you have no favourite projects.</h2>
        @endif

    @if (count($projects) > 0)
        <h2>Your Projects</h2>
        @foreach($projects as $project)
            <a href="/project/{{ $project->id }}"> 
                <div class="project-icon" data-id="{{ $project->id }}">
                    <h5 class="noselect">{{ $project->name }}</h5>
                </div>
            </a>
        @endforeach
    @else
        <h2>Currently you have no projects.</h2>
    @endif

    <a href="{{ route('projects.create') }}" class="btn btn-success">Create New Project</a>

</div>

@endsection
