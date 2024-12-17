<section class="project-tasks-management">
    @if($assignedTasksPaginated->isEmpty())
        <p>No tasks found for this project.</p>
    @else
        <table id="project-tasks-table">
            <thead>
            <tr>
                <th>#</th>
                <th>Project</th>
                <th>Name</th>
                <th>Description</th>
                <th>Start Date</th>
                <th class="project-tasks-sortable-header" data-sort-key="deadline">
                    Deadline
                    <div class="tasks-sort-control">
                        <span class="tasks-sort-icon"></span>
                        <button class="tasks-dropdown-button">⋮</button>
                        <div class="tasks-dropdown-menu" style="display: none;">
                            <button class="tasks-close-button">×</button>
                            <ul>
                                <li data-sort-order="asc">
                                    Sort Ascending
                                    <span class="tasks-remove-selection" style="display: none;">×</span>
                                </li>
                                <li data-sort-order="desc">
                                    Sort Descending
                                    <span class="tasks-remove-selection" style="display: none;">×</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </th>
                <th class="project-tasks-sortable-header" data-sort-key="priority">
                    Priority
                    <div class="tasks-sort-control">
                        <span class="tasks-sort-icon"></span>
                        <button class="tasks-dropdown-button">⋮</button>
                        <div class="tasks-dropdown-menu" style="display: none;">
                            <button class="tasks-close-button">×</button>
                            <ul>
                                <li data-sort-order="asc">
                                    Sort Ascending
                                    <span class="tasks-remove-selection" style="display: none;">×</span>
                                </li>
                                <li data-sort-order="desc">
                                    Sort Descending
                                    <span class="tasks-remove-selection" style="display: none;">×</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </th>
            </tr>
            </thead>
            <tbody>
            @foreach($assignedTasksPaginated as $index => $task)
                <tr class="project-tasks-item" data-task-id="{{ $task->id }}">
                    <td>{{ $assignedTasksPaginated->perPage() * ($assignedTasksPaginated->currentPage() - 1) + $index + 1 }}</td>
                    <td>
                        <a href="{{ route('project.show', ['project' => $task->getProject()->id]) }}" class="task-link">
                            {{ $task->getProject()->name }}
                        </a>
                    </td>
                    <td>
                        <a href="{{ route('project.task.show', ['project' => $task->getProject()->id, 'task' => $task->id]) }}" class="task-link">
                            {{ $task->name }}
                        </a>
                    </td>
                    <td>{{ $task->description }}</td>
                    <td>{{ \Carbon\Carbon::parse($task->start_date)->format('d M Y') }}</td>
                    <td>
                        @if($task->deadline_date)
                            {{ \Carbon\Carbon::parse($task->deadline_date)->format('d M Y') }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        @if($task->priority->value === 'High')
                            <i class="fa-solid fa-flag priority-high"></i> High
                        @elseif($task->priority->value === 'Medium')
                            <i class="fa-solid fa-flag priority-medium"></i> Medium
                        @elseif($task->priority->value === 'Low')
                            <i class="fa-solid fa-flag priority-low"></i> Low
                        @endif
                    </td>
                </tr>
            @endforeach
            <tr class="summary-row">
                <td colspan="4">{{ $projectCount }} {{ $projectCount == 1 ? 'project' : 'projects' }}</td>
                <td>{{ $startDateRange }}</td>
                <td>{{ $deadlineRange }}</td>
                <td>
                    <i class="fa-solid fa-flag priority-high"></i> {{ $priorityCounts['High'] }}
                    <i class="fa-solid fa-flag priority-medium"></i> {{ $priorityCounts['Medium'] }}
                    <i class="fa-solid fa-flag priority-low"></i> {{ $priorityCounts['Low'] }}
                </td>
            </tr>
            </tbody>
        </table>
        <div id="pag_tasks" class="pagination">
            {{ $assignedTasksPaginated->links() }}
        </div>
    @endif
</section>
