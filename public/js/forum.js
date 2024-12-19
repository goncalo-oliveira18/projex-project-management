document.addEventListener('DOMContentLoaded', function () {
    const forumMessagesContainer = document.getElementById('forumMessages');
    const currentUrl = window.location.href;
    const match = currentUrl.match(/\/project\/(\d+)\//);
    const projectId = match[1];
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
                    <img src="${data.account_image}" alt="Profile Picture">
                    <div class="message-header">
                        <div class="account-info">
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
                            form.reset();
                        } else {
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

    const editForm = document.querySelectorAll('.edit-message-form');

    editForm.forEach(form => {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const formE = event.target;
            const formData = new FormData(formE);

            // Send AJAX request
            sendAjaxRequest(
                'POST',
                formE.action,
                Object.fromEntries(formData.entries()),
                function () {
                    const response = JSON.parse(this.response);
                    if (this.status === 200) {
                        // Find the parent message item
                        const messageItem = formE.closest('.message-item');

                        // Update the content within the message-item
                        const messageContent = messageItem.querySelector('.message-content p');
                        messageContent.innerText = formData.get('message').trim();

                        // Hide the edit form and show the updated content
                        formE.style.display = 'none';
                        messageContent.parentElement.style.display = 'block';

                    } else if (this.status === 422) {
                        if (response.errors) {
                            showValidationErrors(form, response.errors);
                        }
                    } else {
                        console.error('An unexpected error occurred:', response.responseText);
                        createToastNotification(false, 'An unexpected error occurred. Please try again.');
                    }
                },
                true
            );
        });
    });

});