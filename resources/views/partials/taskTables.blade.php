
<section id="project-middle">
    <div id="taskTables">
        @if($user->id === $project->project_coordinator_id)
            <a href="{{ route('taskTable.create', ['project' => $project->id]) }}">New Task Table</a>
        @endif


        @forelse ($taskTables as $taskTable)
            <div class="taskTable">
                <h4>{{ $taskTable->name }}</h4>
                <ol class="taskList">
                    @forelse ($taskTable->tasksByPosition as $task)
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
                        <li>
                            <p>No tasks available in this table.</p>
                        </li>
                    @endforelse
                </ol>
                <div class="add-task">
                    <a href="#" class="taskTable-link" data-id="{{ $taskTable->id }}">+</a>
                </div>
            </div>
        @empty
            <p>No task tables available for this project.</p>
        @endforelse
    </div>
</section>
