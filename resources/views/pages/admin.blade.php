@extends('layouts.app')
@section('title', 'Users Management')
@section('content')

<h1>Users Management</h1>
<div class="d-flex">
    
    <form method="GET" action="{{ route('admin.users') }}" class="input-group">
        <input 
            type="text" 
            name="search" 
            class="form-control" 
            placeholder="Search users..." 
            value="{{ $search }}"
        >
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <div class="buttons-row">
    @if(request()->has('search') && request('search') !== '')
        <form method="GET" action="{{ route('admin.users') }}">
            <button type="submit" class="btn btn-secondary">Show All</button>
        </form>
    @endif

    <form method="GET" action="{{ route('register') }}">
        <button type="submit" class="btn btn-success">Add User</button>
    </form>
    </div>
</div>

<div style="margin-bottom: 20px;">
    <button id="showAllUsersBtn" class="btn btn-success" onclick="showTable('all')">All Users</button>
    <button id="showBlockedUsersBtn" class="btn btn-success" onclick="showTable('blocked')">Blocked Users</button>
</div>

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
