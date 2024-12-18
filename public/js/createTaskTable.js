document.addEventListener('DOMContentLoaded', function () {
    const createTaskTableModalLink = document.getElementsByClassName('create-task-table');
    const createTaskTableModal = document.getElementById('createTaskTableModal');
    const closeCreateTaskTableModalButton = document.getElementById('closeCreateTaskTableModal');
    const createTaskTableForm = document.getElementById('createTaskTableForm');

    if (createTaskTableModalLink.length > 0 && createTaskTableModal) {
        // Open modal
        for (let i = 0; i < createTaskTableModalLink.length; i++) {
            createTaskTableModalLink[i].addEventListener('click', function (e) {
                e.preventDefault();
                createTaskTableModal.classList.remove('fade-out-modal');
                createTaskTableModal.classList.add('fade-in-modal');
                createTaskTableModal.firstElementChild.classList.remove('close-modal-anim');
                createTaskTableModal.firstElementChild.classList.add('open-modal-anim');
                createTaskTableModal.style.display = 'flex';
            });
        }
    }

    if (closeCreateTaskTableModalButton && createTaskTableModal) {
        // Close modal
        closeCreateTaskTableModalButton.addEventListener('click', () => {
            createTaskTableModal.classList.remove('fade-in-modal');
            createTaskTableModal.classList.add('fade-out-modal');
            createTaskTableModal.firstElementChild.classList.remove('open-modal-anim');
            createTaskTableModal.firstElementChild.classList.add('close-modal-anim');
        });
    

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { // Check if the 'Escape' key is pressed
                createTaskTableModal.classList.remove('fade-in-modal');
                createTaskTableModal.classList.add('fade-out-modal');
                createTaskTableModal.firstElementChild.classList.remove('open-modal-anim');
                createTaskTableModal.firstElementChild.classList.add('close-modal-anim');
            }
        });
    }

    if (createTaskTableForm) {
        // Handle form submission for Edit Task
        createTaskTableForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            const actionUrl = this.action;

            fetch(actionUrl, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: formData,
            })
                .then(response => response.json())
                .then(data => {
                    if (data.errors) {
                        showValidationErrors(createTaskTableForm, data.errors);
                    } else {
                        location.reload();
                        resetForm(createTaskTableForm);
                    }
                })
                .catch(err => console.error('Error:', err));
        });
    }
});