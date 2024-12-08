document.addEventListener('DOMContentLoaded', function () {
    const forumMessagesContainer = document.getElementById('forumMessages');
    const projectContainer = document.getElementById('project-container');
    const projectId = projectContainer.getAttribute('data-project-id');
    const pusherAppKey = '17c409875705a77f352c';
    const pusherCluster = 'eu';

    // Initialize Pusher
    const pusher = new Pusher(pusherAppKey, {
        cluster: pusherCluster,
        encrypted: true,
    });

    const channel = pusher.subscribe(`projeX`);

    // Listen for the posted-message event
    channel.bind('posted-message', function (data) {
        if (data.project_id === projectId) {
            // Add the new message to the DOM
            const newMessageHtml = `
                <section class="message-item">
                    <div class="message-header">
                        <div class="account-info">
                            <img src="${data.account_image}" alt="Profile Picture">
                            <p class="account-name">${data.account_name}</p>
                        </div>
                        <p class="message-date">${data.message_date}</p>
                    </div>
                    <div class="message-content">
                        <p>${data.message_content}</p>
                    </div>
                </section>
            `;
            forumMessagesContainer.innerHTML += newMessageHtml;
        }
    });


    const form = document.getElementById('forumMessageForm');
    if (form) {
        form.addEventListener('submit', event => {
            event.preventDefault();
            const formData = new FormData(form);
            const xhr = new XMLHttpRequest();
            xhr.open('POST', form.action, true);
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.onload = () => {
                try {
                    const response = JSON.parse(xhr.responseText);

                    if (xhr.status >= 200 && xhr.status < 300) {
                        if (response.errors) {
                            showValidationErrors(form, response.errors);
                            location.reload();
                            form.reset();
                        } else {
                            location.reload();
                            form.reset();
                        }
                    }
                    else if(response.errors) {
                        showValidationErrors(form, response.errors);
                    }
                    else if(response.error){
                        createToastNotification(false, response.error);
                    }
                } catch (e) {
                    console.error('Error parsing server response.');
                }
            };
            xhr.onerror = () => {
                console.error('Network error.');
            };

            xhr.send(formData);
        });
    }


    // Scroll to the bottom on load
    forumMessagesContainer.scrollTop = forumMessagesContainer.scrollHeight;

    // Handle dynamic updates by scrolling to the bottom when new messages are added
    const observer = new MutationObserver(() => {
        forumMessagesContainer.scrollTop = forumMessagesContainer.scrollHeight;
    });
    observer.observe(forumMessagesContainer, { childList: true });

});