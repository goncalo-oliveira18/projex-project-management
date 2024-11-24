document.addEventListener('DOMContentLoaded', function () {
    // Modal elements
    const createProjectModal = document.getElementById('createProjectModal');
    const openCreateProjectModalButton = document.getElementById('createNewProject');
    const closeCreateProjectModalButton = document.getElementById('closeCreateProjectModal');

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
});