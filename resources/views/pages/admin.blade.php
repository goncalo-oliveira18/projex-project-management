@extends('layouts.app')
@section('title', 'Users Management')


    @section('content')

    <div class="d-flex">
    <h1>Users Management</h1>  
    <section class="searchBox">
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


        <div class="buttons-row">
        <form method="GET" action="{{ route('admin.users') }}">
            <button type="submit" class="btn btn-secondary">Show All</button>
        </form>

        <button id="showBlockedUsersBtn" class="btn btn-secondary" onclick="showTable('blocked')">Blocked Users</button>

        <form method="GET" action="{{ route('register') }}">
            <button type="submit" class="btn btn-success">Add User</button>
        </form>
        </div>
    </div>

    <div class="dynamic-content">
    <table id="all_users">
        <thead>
            <tr>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>
                        <!-- Botão para Gerenciar Conta -->
                        @if (!$user->admin)
                        <form action="{{ url('/account/manage', $user->id) }}" method="GET" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-primary">Manage Account</button>
                        </form>
                        @endif

                        <!-- Botão para Bloquear/Desbloquear Usuário -->
                        @if (!$user->admin)
                        <form action="{{ url('/admin/block', $user->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            @if ($user->blocked)
                                <button type="submit" class="btn btn-warning">Unblock</button>
                            @else
                                <button type="submit" class="btn btn-secondary">Block</button>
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
            <th>Name</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($blocked_users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>
                    <!-- Botão para Gerenciar Conta -->
                    <form action="{{ url('/account/manage', $user->id) }}" method="GET" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-primary">Manage Account</button>
                    </form>

                    <!-- Botão para Bloquear/Desbloquear Usuário -->
                    <form action="{{ url('/admin/block', $user->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                            <button type="submit" class="btn btn-warning">Unblock</button>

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
