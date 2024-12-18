document.addEventListener('DOMContentLoaded', function () {
    // Modal elements
    const createProjectModal = document.getElementById('createProjectModal');
    const openCreateProjectModalButton = document.getElementById('createNewProject');
    const closeCreateProjectModalButton = document.getElementById('closeCreateProjectModal');
    const createProjectForm = document.getElementById('createProjectForm');

    // Open modal
    openCreateProjectModalButton.addEventListener('click', () => {
        createProjectModal.classList.remove('fade-out-modal');
        createProjectModal.classList.add('fade-in-modal');
        createProjectModal.firstElementChild.classList.remove('close-modal-anim');
        createProjectModal.firstElementChild.classList.add('open-modal-anim');
        createProjectModal.style.display = 'flex';
    });

    // Close modal
    closeCreateProjectModalButton.addEventListener('click', () => {
        createProjectModal.classList.remove('fade-in-modal');
        createProjectModal.classList.add('fade-out-modal');
        createProjectModal.firstElementChild.classList.remove('open-modal-anim');
        createProjectModal.firstElementChild.classList.add('close-modal-anim');
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { // Check if the 'Escape' key is pressed
            createProjectModal.classList.remove('fade-in-modal');
            createProjectModal.classList.add('fade-out-modal');
            createProjectModal.firstElementChild.classList.remove('open-modal-anim');
            createProjectModal.firstElementChild.classList.add('close-modal-anim');
        }
    });

    // Handle form submission for Edit Task
    createProjectForm.addEventListener('submit', function (e) {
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
                    showValidationErrors(createProjectForm, data.errors);
                } else {
                    location.reload();
                    resetForm(createProjectForm);
                }
            })
            .catch(err => console.error('Error:', err));
    });

    // OPEN PROJECT FROM PROJECT TABLE
    const projects = document.querySelectorAll('.projects-table > tbody > tr');
    projects.forEach(project => {
        project.addEventListener('click', function () {
            window.location.href = project.getAttribute('data-href');
        });
    });
});