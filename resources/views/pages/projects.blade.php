@extends('layouts.app')
@section('title', 'Projects')
@section('content')

    <section class="searchBox">
        <form id="search-form" action="{{ route('projects') }}" method="GET">
            <input
                type="text"
                id="search-input"
                class="search"
                name="search"
                value="{{ $search ?? '' }}"
                placeholder="Search projects..."
                autocomplete="off"
            >
        </form>

        <ol id="results-container" data-url="{{ route('projects.search.ajax') }}">
            @if ($search && $projects->isEmpty())
                <p>No results found for "{{ $search }}".</p>
            @elseif ($search)
                @foreach ($projects as $project)
                    <li class="search-result">
                        <a href="{{ route('project.show', ['project' => $project->id]) }}">
                            <p class="result-name">{{ $project->name }}</p>
                            <p class="result-description">{{ $project->description }}</p>
                        </a>
                    </li>
                @endforeach
            @endif
        </ol>
    </section>

    <div id="all-projects">
        <input type="radio" id="tabMy" name="tab" class="tab" checked="checked"><label for="tabMy">My Projects</label>
        <input type="radio" id="tabFav" name="tab" class="tab"><label for="tabFav">Favourite</label>
    {{--    <input type="radio" id="tabPub" name="tab" class="tab"><label for="tabPub">Public Projects</label>--}}


        <ul>
            <li class="tab-content My">
                <a href="{{ route('projects.create') }}" class="btn-project">
                    <div class="project-icon create-project">
                        <p>Create New Project</p>
                    </div>
                </a>
                @if (count($projects) > 0)
                    @foreach($projects as $project)
                        <a href="/project/{{ $project->id }}" class="btn-project">
                            <div class="project-icon" data-id="{{ $project->id }}"></div>
                            <div class="project-info">
                                <p class="project-name">{{ $project->name }}</p>
                                <p class="project-description">{{ $project->description }}</p>
                            </div>
                        </a>
                    @endforeach
                @else
                    <h2>Currently you have no projects.</h2>
                @endif
                <div class="pagination">
                    {{ $projects->links() }}
                </div>
            </li>
            <li class="tab-content Fav">
                @if (count($favouriteProjects) > 0)
                    @foreach($favouriteProjects as $project)
                        <a href="/project/{{ $project->id }}" class="btn-project">
                            <div class="project-icon" data-id="{{ $project->id }}"></div>
                            <div class="project-info">
                                <p class="project-name">{{ $project->name }}</p>
                                <p class="project-description">{{ $project->description }}</p>
                            </div>
                        </a>
                    @endforeach
                @else
                    <h2>Currently you have no favourite projects.</h2>
                @endif
                <div class="pagination">
                    {{ $favouriteProjects->links() }}
                </div>
            </li>
        </ul>
    </div>

@endsection
