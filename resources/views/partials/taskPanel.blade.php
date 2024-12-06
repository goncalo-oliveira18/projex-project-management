<div id="taskPanel" class="panel">
    <div class="panel-content">
        <div class="panel-header">
            <h2 class="taskTitleModal"></h2>
            <div class="panel-actions">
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
                <button class="icon-button close-panel" id="closePanel">
                    <i class="fa fa-times"></i>
                </button>
            </div>
        </div>
        <div class="panel-body">
            <!-- Task Details Section -->
            <section>
                <p><strong>Description:</strong> <span id="taskDescriptionPanel"></span></p>
                <p><strong>Start Date:</strong> <span id="taskStartDatePanel"></span></p>
                <p><strong>Deadline Date:</strong> <span id="taskDeadlineDatePanel"></span></p>
                <p><strong>Finish Date:</strong> <span id="taskFinishDatePanel"></span></p>
                <p><strong>Priority:</strong> <span id="taskPriorityPanel"></span></p>
                <p><strong>Position:</strong> <span id="taskPositionPanel"></span></p>
            </section>

            <!-- Assignees Section -->
            <section>
                <p>
                    <strong>Assignees:</strong>
                    <span class="icon-button" id="toggleAssignIcon" style="cursor: pointer;">
                                <i class="fa fa-user-plus" id="openAssignIcon"></i>
                                <i class="fa fa-times hidden" id="closeAssignIcon"></i>
                    </span>
                </p>
                <div id="taskAssigneesPanel" class="assignees-list">
                </div>
                @if($isMember)
                    <div id="taskAssignDropdown" class="dropdown-container">
                        <div id="taskAssignPanel" class="usersList">
                        </div>
                    </div>
                @endif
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

            <!-- Task Events Section -->
            <section>
                <p><strong>Task Events:</strong></p>
                <ul class="list-group">
                    <!-- Dynamically populated -->
                </ul>
            </section>

            <!-- Comments Section -->
            <section>
                <p><strong>Comments</strong></p>
                <div id="commentsContainer"></div>
                <div class="comment-form">
                    <form id="commentForm" method="POST" action="">
                        @csrf
                        <textarea name="messageContent" id="messageContent" rows="4" placeholder="Type your comment here..." required></textarea>
                        <button type="submit">Send</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>
