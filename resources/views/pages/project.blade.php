@extends('layouts.app')
@section('title', 'Project Details')
@section('content')

<div class="project-details">
    <h1>{{ $project->name }}</h1>
    <p><strong>Description:</strong> {{ $project->description }}</p>
  
    <a href="{{ route('projects') }}">Back to Projects</a>
</div>

@endsection
