@extends('layouts.app')
@section('title', 'Project Details')
@section('content')
    <script src="{{ asset('js/taskSearch.js') }}" defer></script>
    <script src="{{ asset('js/task.js') }}" defer></script>
    <div class="project-details">
        <p><strong>Description:</strong> {{ $project->description }}</p>
        <section class="searchBox">
            <form id="search-form" action="{{ route('projects.show', ['id' => $project->id]) }}" method="GET">
                <input
                        type="text"
                        id="search-input"
                        class="search"
                        name="search"
                        value="{{ $search ?? '' }}"
                        placeholder="Search tasks..."
                        autocomplete="off"
                >
            </form>

            <ol id="results-container" data-url="{{ route('task.search.ajax', ['project' => $project]) }}">
                @if ($search && ($taskTables->isEmpty() || $taskTables->every(fn($taskTable) => $taskTable->tasks->isEmpty())))
                    <p>No results found for "{{ $search }}".</p>
                @elseif ($search)
                    @foreach ($taskTables as $taskTable)
                        @foreach ($taskTable->tasks as $task)
                            <li class="search-result">
                                <a href="#" class="task-link" data-id="{{ $task->id }}">
                                    <p class="result-name">{{ $task->name }}</p>
                                    <p class="result-description">{{ $task->description }}</p>
                                </a>
                            </li>
                        @endforeach
                    @endforeach
                @endif
            </ol>
        </section>


        <a href="{{ route('invitation.show', ['account' => $user->id, 'project' => $project->id]) }}">Manage Project Members</a>


        {{--@if ($project->coordinator)
            <p><strong>Coordinator:</strong> {{ $project->coordinator->name }}</p>
        @endif

        <h3>Members:</h3>
        <ul>
            @foreach ($project->members as $member)
                <li>
                    <strong>{{ $member->name }}</strong>

                    @if ($member->id == $user->id)
                        <ul>
                            <li><strong>Forum Component:</strong> {{ $member->pivot->forum_component }}</li>
                            <li><strong>Analytics Component:</strong> {{ $member->pivot->analytics_component }}</li>
                            <li><strong>Members Component:</strong> {{ $member->pivot->members_component }}</li>
                            <li><strong>Productivity Component:</strong> {{ $member->pivot->productivity_component }}</li>
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>--}}


        <a href="{{ route('taskTables.show', ['project' => $project->id]) }}">Full Page</a>
        @include('partials.taskTables', ['taskTables' => $taskTables])


        <a href="{{ route('projects') }}">Back to Projects</a>
    </div>



    <!-- Task Details Modal -->
    <div id="taskDetailsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="taskTitleModal"></h2>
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
                <p><strong>Description:</strong> <span id="taskDescriptionModal"></span></p>
                <p><strong>Start Date:</strong> <span id="taskStartDateModal"></span></p>
                <p><strong>Delivery Date:</strong> <span id="taskDeliveryDateModal"></span></p>
                <p><strong>Finish Date:</strong> <span id="taskFinishDateModal"></span></p>
                <p><strong>Priority:</strong> <span id="taskPriorityModal"></span></p>
                <p><strong>Position:</strong> <span id="taskPositionModal"></span></p>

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
                <div class="modal-actions">
                    <button class="icon-button close-modal" id="closeEditModal">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <form id="editTaskForm" action="" method="POST">
                    @csrf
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
                        <label for="editTaskStartDate" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="editTaskStartDate" name="start_date" required>
                    </div>

                    <div class="task-attribute">
                        <label for="editTaskDeliveryDate" class="form-label">Delivery Date</label>
                        <input type="date" class="form-control" id="editTaskDeliveryDate" name="delivery_date">
                    </div>

                    <div class="task-attribute">
                        <label for="editTaskPriority" class="form-label">Priority</label>
                        <select class="form-select" id="editTaskPriority" name="priority" required>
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
                    @csrf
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
                        <label for="createTaskStartDate" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="createTaskStartDate" name="start_date" required>
                    </div>

                    <div class="task-attribute">
                        <label for="createTaskDeliveryDate" class="form-label">Delivery Date</label>
                        <input type="date" class="form-control" id="createTaskDeliveryDate" name="delivery_date">
                    </div>

                    <div class="task-attribute">
                        <label for="createTaskPriority" class="form-label">Priority</label>
                        <select class="form-select" id="createTaskPriority" name="priority" required>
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

@endsection