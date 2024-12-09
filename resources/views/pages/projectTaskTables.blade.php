@extends('layouts.app')
@section('title', 'Project Details')
@section('content')
<script type="text/javascript" src={{ url('js/search.js') }} defer></script>
<script src="{{ asset('js/modal.js') }}" defer></script>
<script src="{{ asset('js/taskSearch.js') }}" defer></script>
<script src="{{ asset('js/task.js') }}" defer></script>
    <div class="project-details">
        <a href="/project/{{ $project->id }}">Back to Project</a>
        @include('partials.taskTables', ['taskTables' => $taskTables])
    </div>
@include('partials.sidebar', ['project' => $project, 'page' => 'tasktables'])
@endsection
