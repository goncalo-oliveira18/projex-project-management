<div class="forum-section">
    <a href="{{ route('project.forum', ['project' => $project->id]) }}" class="view-all-link">Forum Messages</a>
    <div class="forum-container-component">
        <div class="forum-messages-component" id ="forumMessagesContainer">
            @foreach ($forumMessages->reverse() as $message)
                <div class="forum-message">
                    <p><strong>{{ $message->getAccount->name }}:</strong> {{ $message->content }}</p>
                </div>
            @endforeach
        </div>
        @if($isMember)
            <div class="forum-form-component">
                <form id="forumMessageForm" method="POST" action="{{ route('forum.store', ['project' => $project->id]) }}">
                    @csrf
                    <textarea name="messageContent" id="messageContentComponent" rows="4" placeholder="Message..." required></textarea>
                    <button type="submit" class="send-button">
                        <i class="fa fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>