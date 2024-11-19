<h3>Task Tables:</h3>

@forelse ($taskTables as $taskTable)
    <div class="taskTable">
        <h4>{{ $taskTable->name }}</h4>

        <table>
            <thead>
            <tr>
                <th>Task Name</th>
                <th>Description</th>

                <th>Start Date</th>
                <th>Finish Date</th>
                <th>Position</th>
                <td>
                    <a href="{{ route('task.create', ['taskTable' => $taskTable]) }}" target="_top"> Add Task</a>
                </td>


            </tr>
            </thead>
            <tbody>
            @forelse ($taskTable->tasksByPosition as $task)
                <tr>
                    <td>
                    <a href="{{ route('task', $task->id) }}" target="_top">{{ $task->name }}</a>
                    </td>
                    <td>{{ $task->description }}</td>

                    <td>{{ $task->start_date}}</td>
                    <td>{{ $task->finish_date}}</td>
                    <td>{{ $task->position}}</td>

                </tr>
            @empty
                <tr>
                    <td colspan="4">No tasks available in this table.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@empty
    <p>No task tables available for this project.</p>
@endforelse