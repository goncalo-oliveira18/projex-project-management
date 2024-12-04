@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Project Timeline: {{ $project->name }}</h1>

        @if(session('message'))
            <div class="alert alert-{{ session('message.type') }}">
                {{ session('message.text') }}
            </div>
        @endif

        <div class="timeline">
            @if(empty($projectEvents))
                <p>No events found for this project.</p>
            @else
                <ul class="list-group">
                    @foreach($projectEvents as $event)
                        <li class="list-group-item">
                            <strong>{{ $event->date->format('F j, Y') }}</strong> - {{ $event->description() }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
