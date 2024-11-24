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
        @endforelse
    </div>
    @if($taskTables->isEmpty())
        <p>No task tables available for this project.</p>
        @if($isCoordinator)
            <div class = "openCreateTaskTable">
                <a id="create-first-task-table" class="create-task-table" >Create task table</a>
            </div>
        @endif
    @else
        @if($isCoordinator)
            <div class = "openCreateTaskTable">
                <a id="create-task-table" class="create-task-table">+</a>
            </div>
        @endif
    @endif

    @if($isCoordinator)
        <!-- Create Task Table Modal -->
        <div id="createTaskTableModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Create New Task Table</h2>
                    <div class="modal-actions">
                        <button class="icon-button close-modal" id="closeCreateTaskTableModal">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="modal-body">
                    <form id="createTaskTableForm" action="{{ route('taskTable.store', ['project' => $project->id]) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="createTaskTableName" class="form-label">Task Table Name</label>
                            <input type="text" class="form-control" id="createTaskTableName" name="name" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Create Task Table</button>
                    </form>
                </div>
            </div>
        </div>
    @endif

</section>

