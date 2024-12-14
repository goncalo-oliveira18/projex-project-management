@extends('layouts.app')

@section('content')
    <section id="timeline-page">
        <h1 class="page-title">Project Timeline</h1>
        <div class="timeline-container">
            <div class="chart-container">
                {!! $chart->render() !!}
            </div>
            <div class="timeline-details">
                @include('partials.projectEvents', compact('projectEvents', 'project'))
            </div>
            <div id="pag_projectEvents" class="pagination">
                {{ $projectEvents->links() }}
            </div>
        </div>
    </section>
    @include('partials.sidebar', ['project' => $project, 'page' => 'history'])
@endsection
