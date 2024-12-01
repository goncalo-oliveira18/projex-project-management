@extends('layouts.app')
@section('title', 'Users and Projects Management')
@section('content')

    <div class="header-bar">
        <a href="{{ route('projects') }}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Projects</h1></a>
    </div>

    <!-- Tabs para Users e Projects -->
    <div class="tabs">
        <button class="tab-button" onclick="showTab('users')" id="default-tab">Users</button>
        <button class="tab-button" onclick="showTab('projects')">Projects</button>
    </div>

    <!-- Conteúdo das Tabs -->
    <div id="users-tab" class="tab-content">
        <div class="d-flex">
            <div class="add-user">
                <h1>Manage Users</h1>
                <form method="GET" action="{{ route('register') }}">
                    <button type="submit" class="addUser">Add User</button>
                </form>
            </div>

            <section class="searchBox searchUsers">
                <form id="search-form" action="{{ route('admin.users') }}" method="GET">
                    <div class="search-box-input">
                        <input
                            type="text"
                            id="search-input"
                            class="search"
                            name="search"
                            value="{{ $search ?? '' }}"
                            placeholder="Search accounts..."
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

                <div class="filter-dropdown">
                    <div class="filter-options">
                        <a href="#" id="showUsersBtn" class="btn btn-success" onclick="showTable('all'); return false;">
                            All Users
                        </a>
                        <a href="#" id="showBlockedUsersBtn" class="btn btn-success" onclick="showTable('blocked'); return false;">
                            Blocked Users
                        </a>
                    </div>
                    <button id="filter-btn" class="filter-btn">
                        <i class="fas fa-filter"></i>
                    </button>
                </div>

                <ol id="results-container" data-url="{{ route('users.search.ajax') }}">
                    @if ($search && $users->isEmpty())
                        <p>No results found for "{{ $search }}".</p>
                    @elseif ($search)
                        @foreach ($users as $user)
                            <li class="search-result">
                                <a href="/account/manage/{{ $user->id }}">
                                    <p class="result-name">{{ $user->name }}</p>
                                    <p class="result-email">{{ $user->email }}</p>
                                </a>
                            </li>
                        @endforeach
                    @endif
                </ol>
            </section>

            <div class="dynamic-content">
                <table id="all_users">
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
                                            <button type="submit" class="iconB"><i class="fas fa-lock"></i> Block</button>
                                        @endif
                                    </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
                    </tbody>
                </table>
            </div>

            <div id="pag_all" class="pagination">
                {{ $users->appends(request()->query() + ['filter' => 'all'], 'all_users')->links() }}
            </div>
            <div id="pag_blocked" class="pagination">
                {{ $blocked_users->appends(request()->query() + ['filter' => 'blocked'], 'blocked_users')->links() }}
            </div>
        </div>
    </div>

    <!-- Conteúdo para Projects -->
    <div id="projects-tab" class="tab-content" style="display:none;">
        <div class="management-section">
            <div class="add-project">
                <h1>Manage Projects</h1>
            </div>

            <section class="searchBox searchProjects">
                <form id="search-form" action="{{ route('projects.search.ajax') }}" method="GET">
                    <div class="search-box-input">
                        <input
                            type="text"
                            id="search-input-projects"
                            class="search"
                            name="search"
                            value="{{ $search ?? '' }}"
                            placeholder="Search projects..."
                            autocomplete="off"
                            style="padding-right: 30px;"
                        >
                        <i
                            class="fa fa-times-circle clear-icon"
                            id="clear-input-projects"
                            style="display: {{ $search ? 'block' : 'none' }};">
                        </i>
                    </div>
                </form>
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

            <div id="pag_projects" class="pagination">
                {{ $projects->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    <script>
        // Função para alternar entre as Tabs
        function showTab(tab) {
            var usersTab = document.getElementById("users-tab");
            var projectsTab = document.getElementById("projects-tab");
            var usersButton = document.querySelector('.tab-button:nth-child(1)');
            var projectsButton = document.querySelector('.tab-button:nth-child(2)');

            if (tab === 'users') {
                usersTab.style.display = "block";
                projectsTab.style.display = "none";
                usersButton.classList.add('active');
                projectsButton.classList.remove('active');
            } else {
                usersTab.style.display = "none";
                projectsTab.style.display = "block";
                projectsButton.classList.add('active');
                usersButton.classList.remove('active');
            }
        }

        // Define a aba padrão ao carregar a página
        window.onload = function() {
            var defaultTab = document.getElementById("default-tab");
            if (defaultTab) {
                showTab('users');
            }
        };
    </script>

    <style>
        .tab-button.active {
            background-color: #007bff;
            color: white;
        }
    </style>

@endsection
