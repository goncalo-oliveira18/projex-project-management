<div class="forum-section">
    <h3>Forum Messages</h3>
    <div class="forum-messages">
        @foreach ($forumMessages as $message)
            <div class="forum-message">
                <p><strong>{{ $message->getAccount->name }}:</strong> {{ $message->content }}</p>
            </div>
        @endforeach
    </div>
    <a href="{{ route('project.forum', ['project' => $project->id]) }}" class="view-all-link">View All Messages</a>
</div>