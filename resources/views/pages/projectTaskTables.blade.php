@extends('layouts.app')
@section('title', 'Project Details')
@section('content')
    <div class="project-details">
        <a href="/project/{{ $project->id }}">Back to Project</a>
        @include('partials.taskTables', ['taskTables' => $taskTables])
    </div>
@endsection
