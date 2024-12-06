<section class="timeline">
    @if(empty($projectEvents))
        <p>No events found for this project.</p>
    @else
        <ul class="list-group">
            @foreach($projectEvents as $event)
                <li class="list-group-item">
                        <strong>{{ $event->time->format('F j, Y') }}</strong>
                        <span onclick="window.location='{{ route('memberAccount.show', ['project' => $project->id, 'member' => $event->account]) }}'" style="cursor: pointer; text-decoration: underline;">
                                {{ $event->accountInDescription() }}
                        </span>
                        {{ $event->description() }}
                </li>
            @endforeach
        </ul>
    @endif
</section>