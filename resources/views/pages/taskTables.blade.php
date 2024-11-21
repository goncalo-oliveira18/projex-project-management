
<section id="taskTables">
    @if($user->id === $project->project_coordinator_id)
        <a href="{{ route('taskTable.create', ['project' => $project->id]) }}">New Task Table</a>
    @endif


    @forelse ($taskTables as $taskTable)
        <div class="taskTable">
            <h4>{{ $taskTable->name }}</h4>
            <ol class="taskList">
                @forelse ($taskTable->tasksByPosition as $task)
                    <a href="#" class="task-link" data-id="{{ $task->id }}">
                        <li class="task">
                            <section class="taskHead">
                                <p id="taskName">{{ $task->name }}</p>
                                <p id="taskPriority">{{ $task->priority }}</p>
                            </section>
                            <section class="taskBody">
                                <p>{{ $task->description }}</p>
                                <p>{{ $task->start_date}}</p>
                                <p>{{ $task->delivery_date}}</p>
                                <p>{{ $task->finish_date}}</p>
                                <p>{{ $task->position}}</p>
                            </section>
                        </li>
                    </a>
                @empty
                    <li>
                        <p>No tasks available in this table.</p>
                    </li>
                @endforelse
            </ol>
            <div id= "add-task">
                    <a href="{{ route('task.create', ['taskTable' => $taskTable]) }}" target="_top"> Add Task</a>
            </div>
        </div>
    @empty
        <p>No task tables available for this project.</p>
    @endforelse
</section>
