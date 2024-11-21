@extends('layouts.app')

@section('title', 'Create Task Table')

@section('content')
    <div class="container">
        <h2>Create New Task Table</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('taskTable.store', ['project' => $project->id])  }}" method="POST">
            @csrf

            <div class="group">
                <label for="name">Task Table Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <button type="submit" class="btn btn-primary">Create Task Table</button>

        </form>
    </div>

    <a href="{{ route('taskTables.show', ['project' => $project->id]) }}"> BACK </a>
@endsection
