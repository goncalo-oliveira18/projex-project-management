
<section id="project-middle">
    <div id="taskTables">
        @forelse ($taskTables as $taskTable)
            <div class="taskTable">
                <h4>{{ $taskTable->name }}</h4>
                <ol class="taskList">
                    @forelse ($taskTable->tasks as $task)
                        <li class="task">
                            <a href="#" class="task-link" data-id="{{ $task->id }}">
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
                            </a>
                        </li>
                    @empty
                        <li class="table-empty">
                            <p>No tasks available in this table.</p>
                        </li>
                    @endforelse
                </ol>
                <div class="add-task">
                    <a href="#" class="taskTable-link" data-id="{{ $taskTable->id }}">+</a>
                </div>
            </div>
        @empty
        @endforelse
    </div>
    @if($taskTables->isEmpty())
        <p>No task tables available for this project.</p>
        @if($user->id === $project->project_coordinator_id)
            <a href="{{ route('taskTable.create', ['project' => $project->id]) }}" id="create-first-task-table">Create task table</a>
        @endif
    @else
        @if($user->id === $project->project_coordinator_id)
            <a href="{{ route('taskTable.create', ['project' => $project->id]) }}" id="create-task-table">+</a>
        @endif
    @endif
</section>
<script>
    const id_by_posUrl = "{{ route('taskTable.id_by_pos', ['project' => $project->id, 'pos' => ':pos']) }}";
</script>
