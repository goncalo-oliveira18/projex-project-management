@extends('layouts.app')
@section('title', 'Users Management')
@section('content')

<h1>All Users</h1>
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
                    <form action="{{ url('/admin/delete', $user->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $users->links() }}

@endsection
