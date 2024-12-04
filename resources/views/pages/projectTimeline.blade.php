@extends('layouts.app')

@section('content')
    <section id="timeline-page">
        <div class="header-bar">
            <a href="{{route('project.show', ['project' => $project->id])}}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Project Page</h1></a>
        </div>
        <div class="timeline-container">
            <div class="timeline-header">
                <h2>Project Timeline</h2>
            </div>
            <div class="chart-container">
                {!! $chart->render() !!}
            </div>
            <div class="timeline">
                @if(empty($projectEvents))
                    <p>No events found for this project.</p>
                @else
                    <ul class="list-group">
                        @foreach($projectEvents as $event)
                            <li class="list-group-item">
                                <strong>{{ $event->date->format('F j, Y') }}</strong>  {{ $event->description() }}
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>
@endsection
