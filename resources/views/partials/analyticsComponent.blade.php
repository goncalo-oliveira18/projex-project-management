<section class="sidebar-events">
    @if(empty($projectEvents))
        <p class="no-events">No events found.</p>
    @else
        <ul class="events-list-component">
            @foreach($projectEvents as $event)
                <li class="event-item-component">
                    <div class="event-header">
                        <i class="
                            @if ($event->type() === 'Task_Assigned') fa fa-arrow-right
                            @elseif ($event->type() === 'Task_Unassigned') fa fa-arrow-left
                            @elseif ($event->type() === 'Task_Created') fa fa-plus
                            @elseif ($event->type() === 'Task_Completed') fa fa-check
                            @elseif ($event->type() === 'Task_Deactivated') fa fa-trash
                            @else fa fa-calendar
                            @endif
                        event-icon-component"></i>
                        <span class="event-account" onclick="window.location='{{ route('memberAccount.show', ['project' => $project->id, 'member' => $event->account]) }}'">
                           {{ $event->accountInDescription() }}
                    </span>
                    </div>
                    
                    &nbsp;{{$event->description()}} on&nbsp;
                    <strong>{{ $event->time->format('F j, Y') }}</strong>
                </li>
            @endforeach
        </ul>
    @endif
</section>
