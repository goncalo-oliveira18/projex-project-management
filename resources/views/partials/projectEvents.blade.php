<section class="timeline">
    @if(empty($projectEvents))
        <p>No events found for this project.</p>
    @else
        <ul class="list-group">
            @foreach($projectEvents as $event)
                <li class="list-group-item">
                    <strong>{{ $event->time->format('F j, Y') }}</strong>  {{ $event->description() }}
                </li>
            @endforeach
        </ul>
    @endif
</section>