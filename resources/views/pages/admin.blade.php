@extends('layouts.app')
@section('title', 'Users Management')
@section('content')



    <div class="d-flex">
        <div class = "add-user">
            <h1>Manage Users</h1>  
            <form method="GET" action="{{ route('register') }}">
                <button type="submit" class="addUser">Add User</button>
            </form>
        </div>

          
            <section class="searchBoxUsers">
                <div class="search-container">
                    <form id="search-form" action="{{ route('admin.users') }}" method="GET">
                        <input
                            type="text"
                            id="user-search"
                            class="search"
                            name="search"
                            value="{{ $search ?? '' }}"
                            placeholder="Search accounts..."
                            autocomplete="off"
                        >
                    </form>

                    <div class="filter-dropdown">
                        <button id="filter-btn" class="filter-btn">
                            <i class="fas fa-filter"></i> <!-- Font Awesome Icon -->
                        </button>
                        <div class="filter-options">
                            <a href="#" id="showUsersBtn" class="btn btn-success" onclick="showTable('all'); return false;">
                                All Users
                            </a>
                            <a href="#" id="showBlockedUsersBtn" class="btn btn-success" onclick="showTable('blocked'); return false;">
                                Blocked Users
                            </a>
                            </div>
                        </div>
                </div>


                <ol id="results-container-users" data-url="{{ route('users.search.ajax') }}">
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


        <!-- <div class="buttons-row">
        <form method="GET" action="{{ route('admin.users') }}">
            <button type="submit" class="btn btn-secondary">Show All</button>
        </form>

        <button id="showBlockedUsersBtn" class="btn btn-secondary" onclick="showTable('blocked')">Blocked Users</button>

        
        </div> -->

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
                    @foreach ($users as $key => $user)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                            @if (!$user->admin)
                                <form action="{{ url('/account/manage', $user->id) }}" method="GET" style="display:inline;">
                                    @csrf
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
                                @endif
                                </form>

                                <!-- Botão para Deletar Usuário -->
                            <!--  <form action="{{ url('/admin/delete', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                                </form> -->
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>


            <table id="blocked_users">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                    @if($blocked_users->isEmpty()) 
                        <tr>
                            <td colspan="4" style="text-align: center;">No blocked users</td>
                        </tr>
                    @else
                    @foreach ($blocked_users as $key => $blocked_user)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $blocked_user->name }}</td>
                            <td>{{ $blocked_user->email }}</td>
                            <td>
                                @if (!$user->admin)
                                <form action="{{ url('/account/manage', $blocked_user->id) }}" method="GET" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="iconB"><i class="fas fa-edit"></i>Edit</button>
                                </form>
                                @endif
                                @if (!$user->admin)
                                <form action="{{ url('/admin/block', $blocked_user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                        <button type="submit" class="iconB"><i class="fas fa-lock-open"></i>Unblock</button>
          
                                @endif
                                </form>

                                <!-- Botão para Deletar Usuário -->
                            <!--  <form action="{{ url('/admin/delete', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                                </form> -->
                            </td>
                        </tr>
                    @endforeach
                    @endif  
                </tbody>
            </table>
        </div>

    
    </div>



    <div class="pagination">
        {{ $users->appends(request()->query())->links() }}
    </div>

    <script>
        function showTable(type) {

            var allUsers = document.getElementById("all_users");
            var blockedUsers = document.getElementById("blocked_users");

            if (type === 'all') {
                allUsers.style.display = "table";
                blockedUsers.style.display = "none";
            } else if (type === 'blocked') {
                allUsers.style.display = "none";
                blockedUsers.style.display = "table";
            }
        }

        // Optionally, set the default view to show all users
        window.onload = function() {
            showTable('all');
        };
    </script>



@endsection
