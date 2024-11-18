@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Task Details</h1>
    <p><strong>Name:</strong> {{ $task->name }}</p>
    <p><strong>Description:</strong> {{ $task->description }}</p>
    <p><strong>Start Date:</strong> {{ $task->start_date }}</p>
    <p><strong>Delivery Date:</strong> {{ $task->delivery_date }}</p>
    <p><strong>Finish Date:</strong> {{ $task->finish_date }}</p>
    <p><strong>Priority:</strong> {{ $task->priority }}</p>
    <p><strong>Position:</strong> {{ $task->position }}</p>
        
    @if($task->finish_date)
        <form action="{{ route('task.incomplete', $task->id) }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-success">Mark as Incompleted</button>
        </form>
    @else
        <form action="{{ route('task.complete', $task->id) }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-success">Mark as Completed</button>
        </form>
    @endif
    <a href="{{ route('task.edit', $task->id) }}" class="btn btn-primary">Edit Task</a>

    <form action="{{ route('task.delete', $task->id) }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="btn btn-danger">Delete Task</button>
    </form>
</div>
@endsection
