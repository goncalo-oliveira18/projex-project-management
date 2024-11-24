document.addEventListener('DOMContentLoaded', function () {
    const createTaskTableModalLink = document.getElementById('create-task-table');
    const createTaskTableModal = document.getElementById('createTaskTableModal');
    const closeCreateTaskTableModalButton = document.getElementById('closeCreateTaskTableModal');

    // Open modal
    createTaskTableModalLink.addEventListener('click', function (e) {
            e.preventDefault();
            console.log("BOAS");
            createTaskTableModal.style.display = 'block';
    });

    // Close modal
    closeCreateTaskTableModalButton.addEventListener('click', () => {
        createTaskTableModal.style.display = 'none';
    });

    // Close modal when clicking outside the content
    window.addEventListener('click', (event) => {
        if (event.target === createTaskTableModal) {
            createTaskTableModal.style.display = 'none';
        }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { // Check if the 'Escape' key is pressed
            createTaskTableModal.style.display = 'none';
        }
    });
    
});