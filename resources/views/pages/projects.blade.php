@extends('layouts.app')
@section('title', 'Projects')
@section('content')
<script type="text/javascript" src={{ url('js/projectSearch.js') }} defer></script>
<script type="text/javascript" src={{ url('js/createProject.js') }} defer></script>
<script type="text/javascript" src={{ url('js/favouriteProject.js') }} defer></script>
<script type="text/javascript" src="{{ asset('js/modal.js') }}" defer></script>
<script type="text/javascript" src={{ url('js/search.js') }} defer></script>

    <section class="searchBox">
        <form id="search-form" action="{{ route('projects') }}" method="GET">
            <div class="search-container" style="position: relative;">
                <input
                        type="text"
                        id="search-input"
                        class="search"
                        name="search"
                        value="{{ $search ?? '' }}"
                        placeholder="Search projects..."
                        autocomplete="off"
                        style="padding-right: 30px;"
                >
                <i
                        class="fa fa-times-circle clear-icon"
                        id="clear-input"
                        style="display: {{ $search ? 'block' : 'none' }};">
                </i>
            </div>
        </form>
        <!-- Display the search query if it is not empty -->
        @if (!empty($search))
            <div class="search-query-display">
                <p>Showing results for: <strong>{{ $search }}</strong></p>
            </div>
        @endif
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
        <input type="radio" id="tabPub" name="tab" class="tab"><label for="tabPub">Public Projects</label>
        <input type="radio" id="tabArchived" name="tab" class="tab"><label for="tabArchived">Archived Projects</label>



        <ul>
            <li class="tab-content My">
                <a id="createNewProject" class="btn-project">
                    <div class="project-icon create-project">
                        <p>Create New Project</p>
                    </div>
                </a>
                @if (count($projects) > 0)
                    @foreach($projects as $project)
                        <a href="/project/{{ $project->id }}" class="btn-project">
                            <div
                                class="project-icon {{ $project->pivot->is_favourite ? 'favorite-project' : 'not-favorite-project' }}"
                                data-id="{{ $project->id }}"
                            >
                                <b>★</b>
                            </div>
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
                    {{ $projects->appends(request()->query() + ['tab' => 'my'], 'my_projects')->links() }}
                </div>
            </li>
            <li class="tab-content Fav">
                @if (count($favouriteProjects) > 0)
                    @foreach($favouriteProjects as $project)
                        <a href="/project/{{ $project->id }}" class="btn-project">
                            <div class="project-icon favorite-project" data-id="{{ $project->id }}">
                                <b>★</b>
                            </div>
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
                    {{ $favouriteProjects->appends(request()->query() + ['tab' => 'favourite'], 'favourite_projects')->links() }}
                </div>
            </li>
            <li class="tab-content Pub">
                @if (count($publicProjects) > 0)
                    @foreach($publicProjects as $project)
                        <a href="/project/{{ $project->id }}" class="btn-project">
                            <div
                                class="project-icon {{ $project->is_favourite ? 'favorite-project' : 'not-favorite-project' }}"
                                data-id="{{ $project->id }}"
                            >
                                <b>★</b>
                            </div>
                            <div class="project-info">
                                <p class="project-name">{{ $project->name }}</p>
                                <p class="project-description">{{ $project->description }}</p>
                            </div>
                        </a>
                    @endforeach
                @else
                    <h2>Currently there are no public projects.</h2>
                @endif
                <div class="pagination">
                    {{ $publicProjects->appends(request()->query() + ['tab' => 'public'], 'public_projects')->links() }}
                </div>
            </li>
            <li class="tab-content Archived">
                @if (count($archivedProjects) > 0)
                    @foreach($archivedProjects as $project)
                        <a href="/project/{{ $project->id }}" class="btn-project">
                            <div
                                class="project-icon {{ $project->is_favourite ? 'favorite-project' : 'not-favorite-project' }}"
                                data-id="{{ $project->id }}"
                            >
                                <b>★</b>
                            </div>
                            <div class="project-info">
                                <p class="project-name">{{ $project->name }}</p>
                                <p class="project-description">{{ $project->description }}</p>
                            </div>
                        </a>
                    @endforeach
                @else
                    <h2>Currently you have no archived projects.</h2>
                @endif
                <div class="pagination">
                    {{ $archivedProjects->appends(request()->query() + ['tab' => 'archived'], 'archived_projects')->links() }}
                </div>
            </li>

        </ul>
    </div>

    <!-- Create Project Modal -->
    <div id="createProjectModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Create a New Project</h2>
                <div class="panel-actions">
                    <button class="icon-button close-modal" id="closeCreateProjectModal">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <form id="createProjectForm" action="{{ route('projects.store') }}" method="POST">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="form-group">
                        <label for="createProjectName">Project Name</label>
                        <input type="text" class="form-control" id="createProjectName" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="createProjectDescription">Description</label>
                        <textarea class="form-control" id="createProjectDescription" name="description"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="createProjectIsPublic">Is Public</label>
                        <select class="form-control" id="createProjectIsPublic" name="isPublic" required>
                            <option value="">Select an option</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Create Project</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab') || 'my';

            const pagMyLinks = document.querySelectorAll('.My .pagination a');
            const pagFavLinks = document.querySelectorAll('.Fav .pagination a');
            const pagPubLinks = document.querySelectorAll('.Pub .pagination a');
            const pagArchivedLinks = document.querySelectorAll('.Archived .pagination a');
            pagMyLinks.forEach(link => {
                const url = new URL(link.href);
                url.searchParams.set('tab', 'my');
                link.href = url.toString();
            });

            pagFavLinks.forEach(link => {
                const url = new URL(link.href);
                url.searchParams.set('tab', 'favourite');
                link.href = url.toString();
            });

            pagPubLinks.forEach(link => {
                const url = new URL(link.href);
                url.searchParams.set('tab', 'public');
                link.href = url.toString();
            });

            pagArchivedLinks.forEach(link => {
                const url = new URL(link.href);
                url.searchParams.set('tab', 'archived');
                link.href = url.toString();
            });


            if (tab === 'my') document.getElementById('tabMy').checked = true;
            if (tab === 'favourite') document.getElementById('tabFav').checked = true;
            if (tab === 'public') document.getElementById('tabPub').checked = true;
            if (tab === 'archived') document.getElementById('tabArchived').checked = true;
        };
    </script>


@endsection
