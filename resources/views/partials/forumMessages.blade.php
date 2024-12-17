<section class="forum-messages" id="forumMessages">
    <div id="project-container" data-project-id="{{ $project->id }}"></div>
    @foreach($messages as $message)
        <section class="message-item">
            <div class="message-header">
                <div class="account-info">
                    @if($message->getAccount->accountImage && file_exists(public_path($message->getAccount->accountImage->image)))
                        <img src="{{ $message->getAccount->accountImage->image}}" alt="Profile Picture">
                    @else
                        <img src="/assets/account/defaultUser.png" class="round-photo" alt="Profile Picture">
                    @endif
                    <p class="account-name" onclick="window.location='{{ route('memberAccount.show', ['project' => $project->id, 'member' => $message->getAccount]) }}'">{{ $message->getAccount->name }}</p>
                </div>
                <p class="message-date">{{ $message->create_date->format('d M Y, H:i') }}</p>
            </div>
            <div class="message-content">
                <p>{{ $message->content }}</p>
            </div>
            @if($message->getAccount->id === Auth::id())
            <div class="Delete Message">
                <form action="{{ route('forum.delete', ['message' => $message->id]) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="icon-button confirm-action">
                        <i class="fa fa-trash"></i>
                    </button>
                </form>
            </div>
                @endif
        </section>
    @endforeach
</section>
