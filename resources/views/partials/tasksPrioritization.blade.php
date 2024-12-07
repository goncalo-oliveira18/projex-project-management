<section class="tasks-prioritization">
    @if(empty($assignedTasks))
        <p>No tasks found for this project.</p>
    @else
        <table id="tasks-prioritization-table">
            <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Start Date</th>
                <th>Deadline</th>
                <th>Priority</th>
            </tr>
            </thead>
            <tbody>
            @foreach($assignedTasks as $task)
                <tr class="task-prioritization-item">
                    <td>{{$task->name}}</td>
                    <td>{{$task->description}}</td>
                    <td>{{$task->start_date}}</td>
                    <td>{{$task->deadline_date}}</td>
                    <td>{{$task->priority}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</section>