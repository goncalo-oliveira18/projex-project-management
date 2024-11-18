@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Task</h1>
    <form action="{{ route('task.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="task-attribute">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $task->name) }}" required>
        </div>

        <div class="task-attribute">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description">{{ old('description', $task->description) }}</textarea>
        </div>

        <div class="task-attribute">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date', $task->start_date?->format('Y-m-d')) }}" required>
        </div>

        <div class="task-attribute">
            <label for="delivery_date" class="form-label">Delivery Date</label>
            <input type="date" class="form-control" id="delivery_date" name="delivery_date" value="{{ old('start_date', $task->start_date?->format('Y-m-d')) }}">
        </div>

        <div class="task-attribute">
            <label for="finish_date" class="form-label">Finish Date</label>
            <input type="date" class="form-control" id="finish_date" name="finish_date" value="{{ old('finish_date', $task->finish_date) }}">
        </div>

        <div class="task-attribute">
            <label for="priority" class="form-label">Priority</label>
            <select class="form-select" id="priority" name="priority" required>
                <option value="High" {{ old('priority', $task->priority->value ?? null) == 'High' ? 'selected' : '' }}>High</option>
                <option value="Medium" {{ old('priority', $task->priority->value ?? null) == 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="Low" {{ old('priority', $task->priority->value ?? null) == 'Low' ? 'selected' : '' }}>Low</option>
            </select>
        </div>



        <div class="task-attribute">
            <label for="position" class="form-label">Position</label>
            <input type="number" class="form-control" id="position" name="position" value="{{ old('position', $task->position) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Task</button>
    </form>
</div>
@endsection
