<section id="project-middle">
    <div id="taskTables">
        @forelse ($taskTables as $taskTable)
            <div class="taskTable">
                <h4>{{ $taskTable->name }}</h4>
                <ol class="{{ ($isMember)? "taskList" : "taskListView" }}">
                    @forelse ($taskTable->tasks as $task)
                        <li class="task">
                            <a href="#" class="task-link" data-id="{{ $task->id }}">
                                <section class="taskHead">
                                    <p class="taskName">{{ $task->name }}</p>
                                    <p class="taskPriority {{ $task->priority }}">{{ $task->priority }}</p>
                                </section>
                                <section class="taskBody">
                                    <p>{{ $task->description }}</p>
                                </section>
                            </a>
                        </li>
                    @empty
                        <li class="table-empty">
                            <p>No tasks available in this table.</p>
                        </li>
                    @endforelse
                </ol>
                @if($isMember)
                    <div class="add-task tooltip left" data-text="Create a new task">
                        <a href="#" class="taskTable-link" data-id="{{ $taskTable->id }}">+</a>
                    </div>
                @endif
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

    <!-- Task Details Modal -->
    <div id="taskDetailsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="taskTitleModal"></h2>
                <div class="modal-actions">
                    <a href="#" id="commentsLink" class="icon-button">
                        <i class="fa fa-comments"></i>
                    </a>
                    <a href="#" id="viewUsersLink" class="icon-button">
                        <i class="fa fa-users"></i>
                    </a>
                    @if($isMember)
                        <a href="#" id="editTaskLink" class="icon-button">
                            <i class="fa fa-pencil"></i>
                        </a>
                        <form id="deleteTaskForm" action="" method="POST" class="confirmation" style="display:inline;">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            @method('PUT')
                            <button type="submit" class="icon-button confirm-action">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    @endif
                    <button class="icon-button close-modal" id="closeModal">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <p><strong>Description:</strong> <span id="taskDescriptionModal"></span></p>
                <p><strong>Start Date:</strong> <span id="taskStartDateModal"></span></p>
                <p><strong>Delivery Date:</strong> <span id="taskDeliveryDateModal"></span></p>
                <p><strong>Dealine Date:</strong> <span id="taskFinishDateModal"></span></p>
                <p><strong>Priority:</strong> <span id="taskPriorityModal"></span></p>
                <p><strong>Position:</strong> <span id="taskPositionModal"></span></p>
                <p><strong>Assignees:</strong></p>
                <div id="taskAssigneesModal" class="assignees-list">
                </div>
            @if($isMember)
                    <form id="markCompletedForm" action="" method="POST" style="display:inline;">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PATCH')
                        <button type="submit" class="btn btn-success">Mark as Completed</button>
                    </form>
                    <form id="markIncompletedForm" action="" method="POST" style="display:inline;">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PATCH')
                        <button type="submit" class="btn btn-success">Mark as Incompleted</button>
                    </form>
                @endif
            </div>
        </div>
    </div>


    <!-- Assigned Users Modal -->
    <div id="viewUsersModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="taskTitleModal"></h2>
                <div class="modal-actions">
                    <a href="#" class="viewDetailsLink icon-button">
                        <i class="fa-regular fa-file-lines"></i>
                    </a>
                    <button class="icon-button close-modal" id="closeViewUsersModal">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <p><strong>Assigned Accounts</strong></p>
                <ul id="usersList" class="user-list">
                    <!-- Dynamically populated users with checklists -->
                </ul>
            </div>
        </div>
    </div>


@if($isMember)
        <!-- Edit Task Modal -->
        <div id="editTaskModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Edit Task</h2>
                    <div class="modal-actions">
                        <button class="icon-button close-modal" id="closeEditModal">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="modal-body">
                    <form id="editTaskForm" action="" method="POST">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PUT')

                        <div class="task-attribute">
                            <label for="editTaskName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="editTaskName" name="name" required>
                        </div>

                        <div class="task-attribute">
                            <label for="editTaskDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="editTaskDescription" name="description"
                                      style="resize:none"></textarea>
                        </div>

                        <div class="task-attribute">
                            <label for="editTaskDeliveryDate" class="form-label">Delivery Date</label>
                            <input type="date" class="form-control" id="editTaskDeliveryDate" name="delivery_date">
                        </div>

                        <div class="task-attribute">
                            <label for="editTaskPriority" class="form-label">Priority</label>
                            <select class="form-select" id="editTaskPriority" name="priority" required>
                                <option value="" selected>Select an Option</option>
                                <option value="High">High</option>
                                <option value="Medium">Medium</option>
                                <option value="Low">Low</option>
                            </select>
                        </div>

                        <div class="task-attribute" @if(!$isCoordinator) style="display: none;" @endif>
                            <label for="editTaskFinishDate" class="form-label">Deadline Date</label>
                            <input type="date" class="form-control" id="editTaskFinishDate" name="finish_date">
                        </div>

                        <button type="submit" class="btn btn-primary">Update Task</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Create Task Modal -->
        <div id="createModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Create New Task</h2>
                    <div class="modal-actions">
                        <button class="icon-button close-modal" id="closeCreateModal">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="modal-body">
                    <form id="createTaskForm" action="" method="POST">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('POST')
                        <div class="task-attribute">
                            <label for="createTaskName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="createTaskName" name="name" required>
                        </div>

                        <div class="task-attribute">
                            <label for="createTaskDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="createTaskDescription" name="description"
                                      style="resize:none"></textarea>
                        </div>

                        <div class="task-attribute">
                            <label for="createTaskDeliveryDate" class="form-label">Delivery Date</label>
                            <input type="date" class="form-control" id="createTaskDeliveryDate" name="delivery_date">
                        </div>

                        <div class="task-attribute">
                            <label for="createTaskPriority" class="form-label">Priority</label>
                            <select class="form-select" id="createTaskPriority" name="priority" required>
                                <option value="" selected>Select an Option</option>
                                <option value="High">High</option>
                                <option value="Medium">Medium</option>
                                <option value="Low">Low</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Create Task</button>
                    </form>
                </div>
            </div>
        </div>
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
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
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

    <div id="commentsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="taskTitleModal"></h2>
                <div class="modal-actions">
                    <a href="#" class="viewDetailsLink icon-button">
                        <i class="fa-regular fa-file-lines"></i>
                    </a>
                    <button class="icon-button close-modal" id="closeCommentsModal">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <p><strong>Comments</strong></p>
                <div id="commentsContainer"></div>
                <div class="comment-form">
                    <form id="commentForm" method="POST" action="">
                        @csrf
                        <textarea name="messageContent" id="messageContent" rows="4" placeholder="Type your comment here..." required></textarea>
                        <button type="submit">Send</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
