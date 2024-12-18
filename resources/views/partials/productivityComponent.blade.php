<script src="{{asset('js/productivityComponent.js') }}" defer></script>
<section class="sidebar-tasks">
    @if(empty($assignedTasks))
        <p class="no-tasks">No tasks found for this project.</p>
    @else
        <table id ="project-tasks-table" class="sidebar-tasks-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th class="project-tasks-sortable-header" data-sort-key="deadline">
                        Deadline
                        <div class="tasks-sort-control">
                            <span class="tasks-sort-icon"></span>
                            <button class="tasks-dropdown-button">⋮</button>
                            <div class="tasks-dropdown-menu-component" style="display: none;">
                                <ul class="dropdown-content-component">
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
                            <div class="tasks-dropdown-menu-component" style="display: none;">
                                <ul class="dropdown-content-component">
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
                @foreach($assignedTasks as $index => $task)
                    <tr class="sidebar-task-item" data-task-id="{{ $task->id }}">
                        <td>
                            <a href="{{ route('project.task.show', ['project' => $project->id, 'task' => $task->id]) }}" class="sidebar-task-link">
                                {{ Str::limit($task->name, 20) }}
                            </a>
                        </td>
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
               
            </tbody>
        </table>


    @endif
</section>
