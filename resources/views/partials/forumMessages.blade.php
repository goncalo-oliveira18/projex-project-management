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

            </div>

            <p class="message-date">{{ $message->create_date->format('d M Y, H:i') }}</p>

            <div class="message-content">
                <p>{{ $message->content }}</p>
            </div>

            @if($message->getAccount->id === Auth::id())
                <div class ="message-actions">
                    <div class="edit-message">
                        <a href="#" class="editMessageButton" id="edit-message" data-message-id="{{ $message->id }}">
                            Edit
                        </a>
                    </div>

                    <div class="Delete-Message">
                        <form action="{{ route('forum.delete', ['message' => $message->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="confirm-action" id="deleteMessageButton">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            @if($message->getAccount->id === Auth::id())
            <form class="edit-message-form" style="display: none;" action="{{ route('forum.edit', ['message' => $message->id]) }}" method="POST">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                <textarea class="message-input" name="message" rows="1"  required>{{ $message->content }}</textarea>
                <button type="submit" class="saveMessageButton">Save</button>
                <button type="button" class="cancelEditMessage">Cancel</button>
            </form>
            @endif


        </section>
    @endforeach
</section>


