<div class="forum-section">
    <h3>Forum Messages</h3>
    <div class="forum-container">
        <div class="forum-messages">
            @foreach ($forumMessages as $message)
                <div class="forum-message">
                    <p><strong>{{ $message->getAccount->name }}:</strong> {{ $message->content }}</p>
                </div>
            @endforeach
        </div>
        @if($isMember)
            <div class="forum-form-component">
                <form id="forumMessageForm" method="POST" action="{{ route('forum.store', ['project' => $project->id]) }}">
                    @csrf
                    <textarea name="messageContent" id="messageContent" rows="4" placeholder="Message..." required></textarea>
                    <button type="submit">Send</button>
                </form>
            </div>
        @endif
    </div>
    <a href="{{ route('project.forum', ['project' => $project->id]) }}" class="view-all-link">View All Messages</a>
</div>