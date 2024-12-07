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
                    <td>
                        @if($task->priority->value === 'High')
                            <i class="fa-solid fa-flag priority-high"></i> High
                        @elseif($task->priority->value === 'Medium')
                            <i class="fa-solid fa-flag priority-medium"></i> Medium
                        @elseif($task->priority->value === 'Low')
                            <i class="fa-solid fa-flag priority-low"></i> Low
                        @endif
                    </td>
                </tr>
            @endforeach
            <tr class="summary-row">
                <td colspan="2">{{ $taskCount }} tasks</td>
                <td>{{ $startDateRange }}</td>
                <td>{{ $deadlineRange }}</td>
                <td>
                    <i class="fa-solid fa-flag priority-high"></i> {{ $priorityCounts['High'] }}
                    <i class="fa-solid fa-flag priority-medium"></i> {{ $priorityCounts['Medium'] }}
                    <i class="fa-solid fa-flag priority-low"></i> {{ $priorityCounts['Low'] }}
                </td>
            </tr>
            </tbody>
        </table>
    @endif
</section>