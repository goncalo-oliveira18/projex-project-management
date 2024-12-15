<div id="taskPanel" class="panel">
    <div id="content-task-details" class="panel-content">
        <div class="panel-header">
            <h2 class="taskTitleModal"></h2>
            <div class="panel-actions">
                @if($isCoordinator || $project->edit_task_permission)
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
                <button class="icon-button close-panel" id="closePanel">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <p class="taskPriority High"><span id="taskPriorityPanel">High</span></p>
            <p class="startDate date"><strong>Start Date:</strong> <span id="taskStartDatePanel"></span></p>
        </div>
        <div class="details-panel-body">
            <!-- Task Details Section -->
            <section id="details">
                <p class="description"><span id="taskDescriptionPanel"></span></p>
                <p class="date"><strong>Deadline Date:</strong> <span id="taskDeadlineDatePanel"></span></p>
                <p class="date"><strong>Finish Date:</strong> <span id="taskFinishDatePanel"></span></p>
            </section>

            <!-- Assignees Section -->
            <section id="panel-right">
                <section id="assignees">
                    <p>
                        <strong>Assignees:</strong>
                        @if($isCoordinator || $project->assign_tasks_permission)
                            <span class="icon-button" id="toggleAssignIcon" style="cursor: pointer;">
                                    <i class="fa fa-user-plus" id="openAssignIcon"></i>
                                    <i class="fa fa-times hidden" id="closeAssignIcon"></i>
                            </span>
                        @endif
                    </p>
                    <div id="taskAssigneesPanel" class="assignees-list"></div>
                    @if($isCoordinator|| $project->assign_tasks_permission)
                        <div class="search-bar-container" >
                            <input type="text" id="userSearch" placeholder="Search users..." class="search-bar" style="display: none;">
                            <span id="clearSearch" class="clear-search" style="display: none;">&times;</span>
                            <p id="noUsersMessage" style="display: none;">No users found</p>
                            <ul id="taskAssignPanel" class="usersList">
                            </ul>
                        </div>
                    @endif
                </section>
                <section id="button-complete">
                    @if($isMember)
                        <form id="markCompletedForm" action="" method="POST" style="display:inline;">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Mark as Completed</button>
                        </form>
                        <form id="markUncompletedForm" action="" method="POST" style="display:inline;">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Mark as Uncompleted</button>
                        </form>
                    @endif
                </section>
            </section>

            <!-- Task Events Section -->
            <section id="events">
                <p><strong>Task Events:</strong></p>
                <div class="events-scroll">
                    <ul class="list-group">
                        <!-- Dynamically populated -->
                    </ul>
                </div>
            </section>

            <!-- Comments Section -->
            <section id="comments">
                <p><strong>Comments:</strong></p>
                <div id="commentsContainer"></div>
                @if($isMember)
                    <div class="comment-form">
                        <form id="commentForm" method="POST" action="">
                            @csrf
                            <textarea name="messageContent" id="messageContent" rows="4" placeholder="Type your comment here..." required></textarea>
                            <button type="submit">Comment</button>
                        </form>
                    </div>
                @endif
            </section>
        </div>
    </div>
    @if($isCoordinator || $project->edit_task_permission)
        <!-- Edit Task Modal -->
        <div id="content-task-edit" class="panel-content">
            <div class="panel-headerB">
                <div class= "backpanel" id = backToTaskPanel>
                    <button class="icon-buttonB" id="backToTaskPanel">
                        <i class="fa fa-arrow-left"></i>
                    </button>
</div>
                <h2>Edit Task</h2>
                <div class="panel-actions">
                    <button class="icon-button close-panel" id="closeEditModal">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="panel-body">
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
                    @if($isCoordinator || $project->add_deadline_permission)

                        <div class="task-attribute">
                            <label for="editTaskDeadlineDate" class="form-label">Deadline</label>
                            <input type="date" class="form-control" id="editTaskDeadlineDate" name="deadline_date">
                        </div>
                    @endif

                    <div class="task-attribute">
                        <label for="editTaskPriority" class="form-label">Priority</label>
                        <select class="form-select" id="editTaskPriority" name="priority" required>
                            <option value="" selected>Select an Option</option>
                            <option value="High">High</option>
                            <option value="Medium">Medium</option>
                            <option value="Low">Low</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Task</button>
                </form>
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('userSearch');
    const clearSearch = document.getElementById('clearSearch');

    // Quando o usuário começar a digitar, mostrar o "x"
    searchInput.addEventListener('input', function () {
        if (searchInput.value.length > 0) {
            clearSearch.style.display = 'block';  // Mostrar o "x"
        } else {
            clearSearch.style.display = 'none';   // Esconder o "x" se o campo estiver vazio
        }
    });

    // Quando o usuário clicar no "x", limpar o campo de pesquisa
    clearSearch.addEventListener('click', function () {
        searchInput.value = '';  // Limpar o valor
        clearSearch.style.display = 'none';  // Esconder o "x"
        // Aqui você pode também reexibir a lista de usuários, se necessário
    });
});

</script>