<section class="tasks-prioritization">
    @if(empty($taskTables))
        <p>No tasks found for this project.</p>
    @else
        <table id="tasks-prioritization-table">
            <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Description</th>
                <th>Start Date</th>
                <th class="sortable-header" data-sort-key="deadline">
                    Deadline
                    <div class="sort-control">
                        <span class="sort-icon"></span>
                        <button class="dropdown-button">⋮</button>
                        <div class="dropdown-menu" style="display: none;">
                            <button class="close-button">×</button>
                            <ul>
                                <li data-sort-order="asc">
                                    Sort Ascending
                                    <span class="remove-selection" style="display: none;">×</span>
                                </li>
                                <li data-sort-order="desc">
                                    Sort Descending
                                    <span class="remove-selection" style="display: none;">×</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </th>
                <th class="sortable-header" data-sort-key="priority">
                    Priority
                    <div class="sort-control">
                        <span class="sort-icon"></span>
                        <button class="dropdown-button">⋮</button>
                        <div class="dropdown-menu" style="display: none;">
                            <button class="close-button">×</button>
                            <ul>
                                <li data-sort-order="asc">
                                    Sort Ascending
                                    <span class="remove-selection" style="display: none;">×</span>
                                </li>
                                <li data-sort-order="desc">
                                    Sort Descending
                                    <span class="remove-selection" style="display: none;">×</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </th>
            </tr>
            </thead>
            <tbody>
            @php $globalIndex = 1; @endphp
            @foreach($taskTables as $taskTable)
                @foreach($taskTable->tasks as $task)
                    <tr class="task-prioritization-item" data-task-id="{{ $task->id }}">
                        <td>{{ $globalIndex++ }}</td>
                        <td>
                            <a href="#" class="task-link" data-id="{{ $task->id }}">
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
            @endforeach

            </tbody>
        </table>
    @endif
</section>
