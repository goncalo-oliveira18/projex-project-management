@extends('layouts.app')

@section('title', 'Create Project')

@section('content')

<div class="container">
    <h2>Create a New Project</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projects.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label for="name">Project Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="description"></textarea>
        </div>

        <div class="form-group">
            <label for="isPublic">Is Public</label>
            <select class="form-control" id="isPublic" name="isPublic" required>
                <option value="1" selected>Yes</option> <!-- Valor padrão -->
                <option value="0">No</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Create Project</button>
    </form>
</div>

@endsection