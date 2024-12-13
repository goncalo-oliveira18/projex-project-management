@extends('layouts.app')
@section('title', 'Users and Projects Management')
@section('content')
<script type="text/javascript" src={{ url('js/projectSearch.js') }} defer></script>
<script type="text/javascript" src={{ url('js/userSearch.js') }} defer></script>
<script type="text/javascript" src={{ url('js/search.js') }} defer></script>
<script src="{{ asset('js/admin.js') }}" defer></script>
    <div class="header-bar">
        <a href="{{ route('projects') }}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Projects</h1></a>
    </div>

    <!-- Tabs para Users e Projects -->
    <div id="admin-tabs-container">
        <div class="admin-tabs">
            <button class="admin-tab-button active" data-tab="admin-details-form" onclick="showTab('users')" id="default-tab">Users</button>
            <button class="admin-tab-button" data-tab="password-form" onclick="showTab('projects')">Projects</button>
        </div>
    </div>

    <!-- Conteúdo das Tabs -->
    <div id="users-tab" class="tab-content">
        <div class="d-flex">
            <div class="admin-title add-user">
                <h1>Manage Users</h1>
                <form method="GET" action="{{ route('register') }}">
                    <button type="submit" class="addUser">Add User</button>
                </form>
            </div>

            @include('partials.searchBar', [
                'formAction' => route('admin.accounts'),
                'placeholder' => 'Search accounts...',
                'search' => request()->input('search') ?? '',  // Get the current search query
                'filters' => ['All Accounts', 'Blocked', 'Not Blocked'],  // The available filter options
                'currentFilter' => $filter ?? '',
                'resultsUrl' => route('users.search.ajax'),
                'results' => $users->map(fn($user) => [
                    'url' => route('account.show', ['user' => $user->id]),  // URL for each result
                    'name' => $user->name,  // Display the name of the user
                    'description' => $user->email,
                ]),
            ])

            <div class="dynamic-content">
                <table id="users_table">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @if(!$users->isEmpty())
                        @foreach ($users as $key => $user)
                            <tr>
                                <td>{{ $users->firstItem() + $key }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if (!$user->admin)
                                        <form action="{{ url('/account/manage', $user->id) }}" method="GET" style="display:inline;">
                                            <button type="submit" class="iconB"><i class="fas fa-edit"></i>Edit</button>
                                        </form>
                                    @endif

                                    @if (!$user->admin)
                                        <form action="{{ url('/admin/block', $user->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('PATCH')
                                            @if ($user->blocked)
                                                <button type="submit" class="iconB"><i class="fas fa-lock-open"></i>Unblock</button>
                                            @else
                                                <button type="submit" class="iconB"><i class="fas fa-lock"></i>Block</button>
                                            @endif
                                        </form>
                                    @endif

                                    @if (!$user->admin)
                                        <form action="{{ route('account.delete', $user->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="iconB" onclick="return confirm('Are you sure you want to delete this user?')">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" style="text-align: center;">No users found</td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </div>

            <div id="pag_all" class="pagination">
                {{ $users->appends(request()->query() + ['filter' => 'all'], 'all_users')->links() }}
            </div>

        </div>
    </div>

    <!-- Conteúdo para Projects -->
    <div id="projects-tab" class="tab-content" style="display:block;">
        <div class="d-flex">
            <div class="admin-title">
                <h1>Manage Projects</h1>
            </div>

            <section class="searchBox searchUsers">
                <form id="search-form" action="{{ route('admin.accounts') }}" method="GET">
                    <input type="hidden" name="tab" value="projects">
                    <div class="search-box-input">
                        <input
                            type="text"
                            id="search-input"
                            class="search"
                            name="search_projects"
                            value="{{ request()->input('search_projects') ?? '' }}"
                            placeholder="Search projects..."
                            autocomplete="off"
                            style="padding-right: 30px;"
                        >
                        <i
                                class="fa fa-times-circle clear-icon"
                                id="clear-input"
                                style="display: {{ request()->input('search_projects') ? 'block' : 'none' }};">
                        </i>
                    </div>
                </form>

                <ol id="results-container" data-url="{{ route('search.projects.ajax') }}">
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

            <div class="dynamic-content">
                <table id="all_projects">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $key => $project)
                            <tr>
                                <td>{{ $projects->firstItem() + $key }}</td>
                                <td>{{ $project->name }}</td>
                                <td>{{ Str::limit($project->description, 50) }}</td>
                                <td>
                                    <form action="{{ route('project.show', $project->id) }}" method="GET" style="display:inline;">
                                        <button type="submit" class="iconB">
                                            <i class="fas fa-info-circle"></i> Details
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .tab-button.active {
            background-color: #007bff;
            color: white;
        }
    </style>

@endsection
