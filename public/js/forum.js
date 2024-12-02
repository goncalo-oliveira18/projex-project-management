document.addEventListener('DOMContentLoaded', function () {
    const forumMessagesContainer = document.getElementById('forumMessages');
    const projectContainer = document.getElementById('project-container');
    const projectId = projectContainer.getAttribute('data-project-id');

    // Function to poll new messages
    function fetchMessages() {
        fetch(`/project/${projectId}/forum/messages`)
            .then(response => response.json())
            .then(messages => {
                forumMessagesContainer.innerHTML = messages.map(message => `
                    <section class="forum-message">
                        <div class="message-header">
                            <div class="account-info">
                                <img src="${message.account_image ?? '/assets/account/defaultUser.png'}"  class="round-photo" alt="Profile Picture">
                                <p class="account-name">${message.account_name}</p>
                            </div>
                            <p class="message-date">${new Date(message.create_date).toLocaleString()}</p>
                        </div>
                        <div class="message-content">
                            <p>${message.content}</p>
                        </div>
                    </section>
            `).join('');
            });
    }

    // Polling interval
    //setInterval(fetchMessages, 5000);

    const form = document.getElementById('forumMessageForm');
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
                else {
                    showValidationErrors(form, response.errors);
                }
            } catch (e) {
                console.log(xhr.responseText);
                console.error('Error parsing server response.');
            }
        };
        xhr.onerror = () => {
            console.error('Network error.');
        };

        xhr.send(formData);
    });
});