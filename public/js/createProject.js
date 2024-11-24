document.addEventListener('DOMContentLoaded', function () {
    // Modal elements
    const createProjectModal = document.getElementById('createProjectModal');
    const openCreateProjectModalButton = document.getElementById('createNewProject');
    const closeCreateProjectModalButton = document.getElementById('closeCreateProjectModal');
    const createProjectForm = document.getElementById('createProjectForm');

    // Open modal
    openCreateProjectModalButton.addEventListener('click', () => {
        createProjectModal.style.display = 'block';
    });

    // Close modal
    closeCreateProjectModalButton.addEventListener('click', () => {
        createProjectModal.style.display = 'none';
    });

    // Close modal when clicking outside the content
    window.addEventListener('click', (event) => {
        if (event.target === createProjectModal) {
            createProjectModal.style.display = 'none';
        }
    });

    window.addEventListener('click', (event) => {
        if (event.target === createProjectModal) {
            createProjectModal.style.display = 'none';
        }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { // Check if the 'Escape' key is pressed
            createProjectModal.style.display = 'none';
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
                    setTimeout(() => {
                        alert(data.message);
                    },1000)
                    resetForm(createProjectForm);
                }
            })
            .catch(err => console.error('Error:', err));
    });
});