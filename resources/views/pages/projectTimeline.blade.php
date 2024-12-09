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
            <div class="timeline-details">
                @include('partials.projectEvents', compact('projectEvents', 'project'))
            </div>
        </div>
    </section>
    @include('partials.sidebar', ['project' => $project, 'page' => 'history'])
@endsection
