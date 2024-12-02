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

    xhr.onload = () => {
        if (xhr.status >= 200 && xhr.status < 300) {
            try {
                console.log(xhr.responseText);
                const response = JSON.parse(xhr.responseText);
                console.log('Message sent successfully:', response);
                form.reset();
                fetchMessages();
            } catch (e) {
                console.error('Error parsing response JSON:', e.message);
            }
        } else {
            console.error(`Failed to send message. Status: ${xhr.status}`);
        }
    };

    xhr.onerror = () => {
        console.error('An error occurred during the request.');
    };

    xhr.send(formData);
});
