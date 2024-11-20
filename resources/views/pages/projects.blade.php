@extends('layouts.app')
@section('title', 'Projects')
@section('content')

    <section class="search">
        <form id="search-form" action="{{ route('projects') }}" method="GET">
            <input
                type="text"
                id="search-input"
                name="query"
                value="{{ $query ?? '' }}"
                placeholder="Search projects..."
                autocomplete="off"
            >
            <button type="submit">Search</button>
        </form>

        <div id="results-container" data-url="{{ route('projects.search.ajax') }}" style="max-height: 300px; overflow-y: auto; margin-top: 20px;">
            @if ($query && $projects->isEmpty())
                <p>No results found for "{{ $query }}".</p>
            @elseif ($query)
                @foreach ($projects as $project)
                    <div class="project">
                        <h3>{{ $project->name }}</h3>
                        <p>{{ $project->description }}</p>
                    </div>
                @endforeach
            @else
                @foreach ($projects as $project)
                    <div class="project">
                        <h3>{{ $project->name }}</h3>
                        <p>{{ $project->description }}</p>
                    </div>
                @endforeach
            @endif
        </div>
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
            </li>
        </ul>
    </div>

@endsection
