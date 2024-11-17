@extends('layouts.app')
@section('title', 'Users Management')
@section('content')

<h1>Users Management</h1>
<div class="d-flex justify-content-between align-items-center mb-4">
        <form method="GET" action="{{ route('admin.users') }}" class="d-flex">
            <div class="input-group">
                <input 
                    type="text" 
                    name="search" 
                    class="form-control" 
                    placeholder="Search users..." 
                    value="{{ $search }}" 
                >

                <button type="submit" class="btn btn-primary">Search</button>

                @if(request()->has('search') && request('search') !== '')
                    <button type="submit" class="btn btn-secondary" name="search" value="">Show All</button>
                @endif
            </div>
        </form>

        <form method="GET" action="{{ route('register') }}">
            <button type="submit" class="btn btn-success">Add User</button>
        </form>
    </div>

<table>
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
                    <form action="{{ url('/account/manage', $user->id) }}" method="GET" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-primary">Manage Account</button>
                    </form>

                    <!-- Botão para Bloquear/Desbloquear Usuário -->
                    <form action="{{ url('/admin/block', $user->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        @if ($user->blocked)
                            <button type="submit" class="btn btn-warning">Unblock</button>
                        @else
                            <button type="submit" class="btn btn-secondary">Block</button>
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

{{ $users->links() }}

@endsection
