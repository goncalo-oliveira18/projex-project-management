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
                <div class="edit-message">
                    <a href="#" class="editMessageButton"  data-message-id="{{ $message->id }}">
                        <i class="fa fa-pencil"></i>
                    </a>
                </div>
            @endif

            @if($message->getAccount->id === Auth::id())
                <form class="edit-message-form" style="display: none;" action="{{ route('forum.edit', ['message' => $message->id]) }}" method="POST">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                    <textarea class="message-input" name="message" rows="2" style="width: 100%;" required>{{ $message->content }}</textarea>
                    <button type="submit" class="saveMessageButton">Save</button>
                    <button type="button" class="cancelEditMessage">Cancel</button>
                </form>
            @endif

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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editMessageButton = document.querySelectorAll('.editMessageButton');
        const cancelButton = document.querySelectorAll('.cancelEditMessage');

        editMessageButton.forEach(button => {
            button.addEventListener('click', function (event) {
                event.preventDefault();

                // Find corresponding edit form
                const messageItem = this.closest('.message-item');
                const editForm = messageItem.querySelector('.edit-message-form');
                const messageContent = messageItem.querySelector('.message-content');

                messageContent.style.display = 'none';
                editForm.style.display = 'block';
            });
        });
        cancelButton.forEach(button=> {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                const messageItem = this.closest('.message-item');
                const editForm = messageItem.querySelector('.edit-message-form');
                const messageContent = messageItem.querySelector('.message-content');
                messageContent.style.display = 'block';
                editForm.style.display = 'none';
            });
        });

        //Handle Submission
        document.addEventListener('DOMContentLoaded', function () {
            const editForm = document.querySelectorAll('.edit-message-form');

            editForm.forEach(form => {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();

                    const messageItem = this.closest('.message-item');
                    const messageText = messageItem.querySelector('.message-text');
                    const editForm = this;

                    // Prepare data
                    const formE = event.target;
                    const formData = new FormData(formE);


                    // Send AJAX request using the custom function
                    sendAjaxRequest(
                        'POST',
                        formE.action,
                        //data,
                        Object.fromEntries(formData.entries()),
                        function () {
                            //const response = JSON.parse(this.responseText);
                        if (this.status === 200) {

                            const messageDispaly = document.querySelector('.message-content');
                            messageDispaly.innerText = formData.get('content').trim();

                            formE.style.display ='none';
                            document.querySelector('.messageContent').style.display = 'block';

                            //createToastNotification(true, response.message);

                        }  else if (this.status === 422) {
                        // Show validation errors if any
                        if (response.errors) {
                            showValidationErrors(form, response.errors);
                        }

                    }  else {
                            console.error('An unexpected error occurred:', this.responseText);
                            createToastNotification(false, 'An unexpected error occurred. Please try again.');
                        }
                    },
                        true
                    );
                });
            });
        });
    });
</script>
