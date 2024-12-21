document.addEventListener('DOMContentLoaded', function () {
    const forumMessagesContainer = document.getElementById('forumMessagesContainer');
    const currentUrl = window.location.href;
    const match = currentUrl.match(/\/project\/(\d+)\/?/);
    const projectId = match[1];
    const pusherAppKey = '17c409875705a77f352c';
    const pusherCluster = 'eu';

    // Initialize Pusher for real-time messaging
    const pusher = new Pusher(pusherAppKey, {
        cluster: pusherCluster,
        encrypted: true,
    });

    const channel = pusher.subscribe(`projeX`);

    // Listen for the posted-message event
    channel.bind('posted-message', function (data) {
        if (data.project_id == projectId) {
            // Add the new message to the DOM
            addMessageToForum(data);
        }
    });

    const form = document.getElementById('forumMessageForm');
    let accountId = null;
    if (form) {
        accountId = form.getAttribute('data-account-id') || null;
        form.addEventListener('submit', event => {
            event.preventDefault();
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            sendAjaxRequest(
                'POST',
                form.action,
                data,
                function () {
                    try {
                        const response = JSON.parse(this.responseText);

                        if (this.status >= 200 && this.status < 300) {
                            if (response.errors) {
                                showValidationErrors(form, response.errors);
                                form.reset();
                            } else {
                                createToastNotification(true, response.success);
                                form.reset();
                            }
                        } else if (response.errors) {
                            showValidationErrors(form, response.errors);
                        } else if (response.error) {
                            createToastNotification(false, response.error);
                        }
                    } catch (e) {
                        console.error('Error parsing server response.');
                    }
                },
                true // JSON format is used
            );
        });
    }

    function addMessageToForum(message) {
        const seeAll = '<a href="http://localhost:8000/project/0/forum" class="view-all-link">See all</a>';
        const newMessageHtml = `
        <div class="forum-message">
            <p><strong>${message.account_name}:</strong> ${message.message_content}</p>
        </div>
        `;

        if (forumMessagesContainer.firstElementChild.classList.contains('no-messages')) {
            forumMessagesContainer.innerHTML = '';
        }

        // Add the message HTML to the forum
        forumMessagesContainer.innerHTML = newMessageHtml + forumMessagesContainer.innerHTML;
        if (forumMessagesContainer.children.length === 30) {
            forumMessagesContainer.innerHTML += seeAll;
        }
        else if (forumMessagesContainer.children.length > 31) {
            forumMessagesContainer.firstChild.remove();
            forumMessagesContainer.removeChild(forumMessagesContainer.children[30]);
        }
    }


    // Scroll to the bottom on load
    forumMessagesContainer.scrollTop = forumMessagesContainer.scrollHeight;

    // Handle dynamic updates by scrolling to the bottom when new messages are added
    const observer = new MutationObserver(() => {
        forumMessagesContainer.scrollTop = forumMessagesContainer.scrollHeight;
    });
    observer.observe(forumMessagesContainer, { childList: true });
});
