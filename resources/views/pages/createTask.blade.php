@extends('layouts.app')
@section('title', 'Create Task')
@section('content')

    <div class="create-project">
        <h2> Create New Task </h2>

        <form method="POST" action="{{ route('task.store', ['taskTable' => $taskTable->id]) }}">
            {{ csrf_field() }}

            <div class = "form-group">
                <label for="name"> Task Name </label>
                <input type="text class" class="form-control" id="name" name="name" required>

                <label for="description"> Task Description</label>
                <input type="text class" class="form-control" id="description" name="description">

                <label for="start_date"> Start Date</label>
                <input type="date" class="form-control" id="start_date" name="start_date" required>

                <label for="delivery_date"> Delivery Date</label>
                <input type="date" class="form-control" id="delivery_date" name="delivery_date">

                <label for="finish_date"> Finish Date</label>
                <input type="date" class="form-control" id="finish_date" name="finish_date">

                <label for="priority">Priority</label>
                <select id="priority" name="priority" required>
                    <option value="">Select Priority</option>
                    <option value="High" {{ old('priority') == 'High' ? 'selected' : '' }}>High</option>
                    <option value="Medium" {{ old('priority') == 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Low" {{ old('priority') == 'Low' ? 'selected' : '' }}>Low</option>
                </select>
            </div>
                <button type="submit" class="btn btn-primary"> Create Task</button>

        </form>

    </div>



@endsection