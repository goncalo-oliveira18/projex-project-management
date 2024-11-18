@extends('layouts.app')
@section('title', 'Users Management')
@section('content')

<h1>All Users</h1>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <!-- Ações como Editar ou Deletar podem ser adicionadas aqui -->
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
