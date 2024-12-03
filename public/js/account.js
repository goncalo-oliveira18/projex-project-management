document.addEventListener('DOMContentLoaded', function () {
    const pusherAppKey = '17c409875705a77f352c';
    const pusherCluster = 'eu';
    const pusher = new Pusher(pusherAppKey, {
        cluster: pusherCluster,
        encrypted: true,
    });

    const channel = pusher.subscribe(`projeX`);

    channel.bind('invited-to-project', function (data) {
        // Check if the invitation is for the logged-in user
        if (data.account_id === window.userId) {
            // Update the invitations list dynamically
            const invitationItem = `
                <li class="invitation-item">
                    <p class="invitation-project">${data.project_name}</p>
                    <div class="invitation-actions">
                        <form action="/invitation/accept/${data.invitation_id}" method="POST">
                            <button type="submit" class="accept-btn" title="Accept"><i class="fas fa-check"></i></button>
                        </form>
                        <form action="/invitation/decline/${data.invitation_id}" method="POST">
                            <button type="submit" class="decline-btn" title="Decline"><i class="fas fa-times"></i></button>
                        </form>
                    </div>
                </li>
            `;

            // Get the invitations list and insert the new invitation at the top
            const invitationsList = document.querySelector('.invitations-list');

            if (invitationsList) {
                invitationsList.insertAdjacentHTML('afterbegin', invitationItem);
            } else {
                // If the list doesn't exist (meaning it's the first invitation), create it
                const invitationsSection = document.querySelector('.invitations-section');
                const newInvitationsList = document.createElement('ul');
                newInvitationsList.classList.add('invitations-list');
                newInvitationsList.insertAdjacentHTML('afterbegin', invitationItem);

                // Add the new list to the DOM
                invitationsSection.appendChild(newInvitationsList);
            }

            // Optionally, update or remove the "No invitations" message if it's shown
            const noInvitationsMessage = document.querySelector('.no-invitations');
            if (noInvitationsMessage) {
                noInvitationsMessage.remove();
            }
        }
    });
});
