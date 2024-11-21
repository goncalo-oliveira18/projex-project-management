<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - @yield('title')</title>

        <!-- Styles -->
        <link href="{{ url('css/milligram.min.css') }}" rel="stylesheet">
        <link href="{{ url('css/app.css') }}" rel="stylesheet">
        <link href="{{ url('css/account.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
        <script type="text/javascript">
            // Fix for Firefox autofocus CSS bug
            // See: http://stackoverflow.com/questions/18943276/html-5-autofocus-messes-up-css-loading/18945951#18945951
        </script>
        <script type="text/javascript" src={{ url('js/app.js') }} defer>
        </script>
    </head>
    <body>
        <section id="taskTables">
            @if($user->id === $project->project_coordinator_id)
                <a href="{{ route('taskTable.create', ['project' => $project->id]) }}">New Task Table</a>
            @endif


            @forelse ($taskTables as $taskTable)
                <div class="taskTable">
                    <h4>{{ $taskTable->name }}</h4>
                    <a href="{{ route('task.create', ['taskTable' => $taskTable]) }}" target="_top"> Add Task</a>
                    <ol class="taskList">
                        @forelse ($taskTable->tasksByPosition as $task)
                            <li class="task">
                                <section class="taskHead">
                                    <a href="#" class="task-link" data-id="{{ $task->id }}"><p id="taskName">{{ $task->name }}</p></a>
                                    <p id="taskPriority">{{ $task->priority }}</p>
                                </section>
                                <section class="taskBody">
                                    <p>{{ $task->description }}</p>

                                    <p>{{ $task->start_date}}</p>
                                    <p>{{ $task->delivery_date}}</p>
                                    <p>{{ $task->finish_date}}</p>
                                    <p>{{ $task->position}}</p>
                                </section>
                            </li>
                        @empty
                            <li>
                                <p>No tasks available in this table.</p>
                            </li>
                        @endforelse
                    </ol>
                </div>
            @empty
                <p>No task tables available for this project.</p>
            @endforelse
        </section>
    </body>
</html>