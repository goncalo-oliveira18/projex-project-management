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
                    <a href="#" class="task-link" data-id="{{ $task->id }}">{{ $task->name }}</a>
                    </td>
                    <td>{{ $task->description }}</td>
                    <td>{{ $task->start_date}}</td>
                    <td>{{ $task->finish_date}}</td>
                    <td>{{ $task->position}}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No tasks available in this table.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@empty
    <p>No task tables available for this project.</p>
@endforelse

<!-- Task Details Modal -->
<div id="taskDetailsModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="taskTitle"></h2>
            <div class="modal-actions">
                <a href="#" id="editTaskLink" class="icon-button">
                    <i class="fa fa-pencil"></i>
                </a>
                <form id="deleteTaskForm" action='' method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="icon-button">
                        <i class="fa fa-trash"></i>
                    </button>
                </form>
                <button class="icon-button close-modal" id="closeModal">
                    <i class="fa fa-times"></i>
                </button>
            </div>
        </div>
        <div class="modal-body">
            <p><strong>Description:</strong> <span id="taskDescription"></span></p>
            <p><strong>Start Date:</strong> <span id="taskStartDate"></span></p>
            <p><strong>Delivery Date:</strong> <span id="taskDeliveryDate"></span></p>
            <p><strong>Finish Date:</strong> <span id="taskFinishDate"></span></p>
            <p><strong>Priority:</strong> <span id="taskPriority"></span></p>
            <p><strong>Position:</strong> <span id="taskPosition"></span></p>

            <form id="markCompletedForm" action="" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-success">Mark as Completed</button>
            </form>
            <form id="markIncompletedForm" action="" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-success">Mark as Incompleted</button>
            </form>
        </div>
    </div>
</div>


<!-- Edit Task Modal -->
<div id="editTaskModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Task</h2>
            <button class="icon-button close-modal" id="closeEditModal">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <form id="editTaskForm" action="" method="POST">
                @csrf
                @method('PUT')

                <div class="task-attribute">
                    <label for="editName" class="form-label">Name</label>
                    <input type="text" class="form-control" id="editName" name="name" required>
                </div>

                <div class="task-attribute">
                    <label for="editDescription" class="form-label">Description</label>
                    <textarea class="form-control" id="editDescription" name="description"></textarea>
                </div>

                <div class="task-attribute">
                    <label for="editStartDate" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="editStartDate" name="start_date" value="{{ old('start_date', $task->start_date?->format('Y-m-d')) }}"required>
                </div>

                <div class="task-attribute">
                    <label for="editDeliveryDate" class="form-label">Delivery Date</label>
                    <input type="date" class="form-control" id="editDeliveryDate" name="delivery_date">
                </div>

                <div class="task-attribute">
                    <label for="editFinishDate" class="form-label">Finish Date</label>
                    <input type="date" class="form-control" id="editFinishDate" name="finish_date">
                </div>

                <div class="task-attribute">
                    <label for="editPriority" class="form-label">Priority</label>
                    <select class="form-select" id="editPriority" name="priority" required>
                        <option value="High">High</option>
                        <option value="Medium">Medium</option>
                        <option value="Low">Low</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Update Task</button>
            </form>
        </div>
    </div>
</div>