document.addEventListener('DOMContentLoaded', function () {

        const editPrivacyIcon = document.getElementById('edit-privacy-icon');
        const privacyForm = document.querySelector('#privacy-settings form'); // Seleciona o formulário dentro do container
        const cancelButton = document.getElementById('cancel-edit-privacy'); 
        // Inicialmente, o formulário está escondido
        privacyForm.style.display = 'none';
    
        // Quando clicar no ícone do lápis
        editPrivacyIcon.addEventListener('click', function (e) {
            e.preventDefault();
            privacyForm.style.display = 'block'; // Mostra o formulário
        });
    
        // Quando clicar no botão "Cancel"
        cancelButton.addEventListener('click', function () {
            privacyForm.style.display = 'none'; // Esconde o formulário
            privacyDisplay.style.display = 'block'; // Mostra o texto
        });



    const descriptionDisplay = document.getElementById('description-display');
    const descriptionForm = document.getElementById('description-form');
    const descriptionInput = document.getElementById('description-input');
    const editDescriptionIcon = document.getElementById('edit-description-icon');
    const cancelEditDescriptionButton = document.getElementById('cancel-edit-description');

    editDescriptionIcon.addEventListener('click', function (e) {
        e.preventDefault();
        descriptionDisplay.style.display = 'none';
        descriptionForm.style.display = 'block';
    });

    cancelEditDescriptionButton.addEventListener('click', function () {
        descriptionForm.style.display = 'none';
        descriptionDisplay.style.display = 'block';
        descriptionInput.value = descriptionDisplay.querySelector('p').innerText.trim();
    });

    const editIcon = document.getElementById('editCoordinatorIcon');
    const changeSection = document.getElementById('change-coordinator-section');

    if (editIcon) {
        editIcon.addEventListener('click', function (event) {
            event.preventDefault();
            changeSection.style.display = changeSection.style.display === 'none' ? 'block' : 'none';
        });
    }
    const newCoordinatorSelect = document.getElementById('new-coordinator');
    const changeCoordinatorForm = document.getElementById('change-coordinator-form');
    const projectContainer = document.getElementById('project-container');
    const projectId = projectContainer.getAttribute('data-project-id');
    initializePusher(projectId);

    const updateFormAction = () => {
        const selectedCoordinatorId = newCoordinatorSelect.value;

        changeCoordinatorForm.action = `/project/${projectId}/changeCoordinator/${selectedCoordinatorId}`;
    };

    updateFormAction();

    newCoordinatorSelect.addEventListener('change', updateFormAction);

    document.getElementById('invite-user-form').addEventListener('submit', function (event) {
        event.preventDefault();

        const form = event.target;
        const formData = new FormData(form);

        const xhr = new XMLHttpRequest();
        xhr.open('POST', form.action, true);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

        xhr.onload = function () {
            const response = JSON.parse(xhr.responseText);

            if (xhr.status === 200) {
                resetForm(form);
                createToastNotification(true, response.message);
            } else if (xhr.status === 422) {
                if (response.errors) {
                    showValidationErrors(form, response.errors);
                }
            } else {
                console.error('An unexpected error occurred:', xhr.responseText);
                createToastNotification(false, 'An unexpected error occurred. Please try again.');
            }
        };

        xhr.onerror = function () {
            console.error('Network error occurred.');
            createToastNotification(false, 'A network error occurred. Please try again.');
        };

        xhr.send(formData);
    });

    document.getElementById('description-form').addEventListener('submit', function (event) {
        event.preventDefault();

        const form = event.target;
        const formData = new FormData(form);

        const xhr = new XMLHttpRequest();
        xhr.open('POST', form.action, true);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

        xhr.onload = function () {
            const response = JSON.parse(xhr.responseText);

            if (xhr.status === 200) {
                resetForm(form);
                createToastNotification(true, response.message);
                cancelEditDescriptionButton.click();

            } else if (xhr.status === 422) {
                if (response.errors) {
                    showValidationErrors(form, response.errors);
                }
            } else {
                console.error('An unexpected error occurred:', xhr.responseText);
                createToastNotification(false, 'An unexpected error occurred. Please try again.');
            }
        };

        xhr.onerror = function () {
            console.error('Network error occurred.');
            createToastNotification(false, 'A network error occurred. Please try again.');
        };

        xhr.send(formData);
    });


});

function initializePusher(projectId){
    const pusherAppKey = '17c409875705a77f352c';
    const pusherCluster = 'eu';
    const pusher = new Pusher(pusherAppKey, {
        cluster: pusherCluster,
        encrypted: true,
    });
    const channel = pusher.subscribe('projeX');
    channel.bind('invited-to-project', function (data) {
        // Ensure the event belongs to the correct project
        if (projectId == data.project_id) {
            const name = data.account_name;
            const email = data.account_email;
            // Find the table body
            const tableBody = document.querySelector('.invited-accounts-rows');
            const newRow = document.createElement('tr');
            // Populate the row with data
            newRow.innerHTML = `
            <td>${name}</td>
            <td>
                ${email}
                <p class="pending-invitation">Invitation Pending</p>
            </td>
        `;
            // Append the new row to the table
            tableBody.appendChild(newRow);
        }
    });
}