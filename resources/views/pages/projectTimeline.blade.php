@extends('layouts.app')

@section('content')
    <section id="timeline-page">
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
            <div id="pag_projectEvents" class="pagination">
                {{ $projectEvents->links() }}
            </div>
        </div>
    </section>
    @include('partials.sidebar', ['project' => $project, 'page' => 'history'])
@endsection
