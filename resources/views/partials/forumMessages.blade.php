<section class="forum-messages" id="forumMessages">
    <div id="project-container" data-project-id="{{ $project->id }}"></div>
    @foreach($forumMessages as $message)
        <section class="forum-message">
            <div class="message-header">
                <div class="account-info">
                    @if($message->getAccount->accountImage && file_exists(public_path($message->getAccount->accountImage->image)))
                        <img src="{{ $message->getAccount->accountImage->image}}" alt="Profile Picture">
                    @else
                        <img src="/assets/account/defaultUser.png" class="round-photo" alt="Profile Picture">
                    @endif
                    <p class="account-name">{{ $message->getAccount->name }}</p>
                </div>
                <p class="message-date">{{ $message->create_date->format('d M Y, H:i') }}</p>
            </div>
            <div class="message-content">
                <p>{{ $message->content }}</p>
            </div>
        </section>
    @endforeach
</section>
