document.addEventListener('DOMContentLoaded', function () {
    // Get all task links
    const taskLinks = document.querySelectorAll('.task-link');

    // Modal elements
    const modal = document.getElementById('taskDetailsModal');
    const taskTitle = document.getElementById('taskTitle');
    const taskDescription = document.getElementById('taskDescription');
    const taskStartDate = document.getElementById('taskStartDate');
    const taskDeliveryDate = document.getElementById('taskDeliveryDate');
    const taskFinishDate = document.getElementById('taskFinishDate');
    const taskPriority = document.getElementById('taskPriority');
    const taskPosition = document.getElementById('taskPosition');
    const editTaskLink = document.getElementById('editTaskLink');
    const deleteTaskForm = document.getElementById('deleteTaskForm');
    const markCompletedForm = document.getElementById('markCompletedForm');
    const closeModal = document.getElementById('closeModal');

    // Close modal
    closeModal.addEventListener('click', () => {
        modal.style.display = 'none';
    });

    // Task link click handler
    taskLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const taskId = this.dataset.id;

            // Fetch task details (replace with your actual endpoint)
            fetch(`/task/${taskId}`)
                .then(response => response.json())
                .then(task => {
                    // Populate modal fields
                    taskTitle.textContent = task.name;
                    taskDescription.textContent = task.description;
                    taskStartDate.textContent = task.start_date;
                    taskDeliveryDate.textContent = task.delivery_date || 'N/A';
                    taskFinishDate.textContent = task.finish_date || 'N/A';
                    taskPriority.textContent = task.priority;
                    taskPosition.textContent = task.position;

                    // Update links and forms
                    editTaskLink.href = `/task/${task.id}/edit`;
                    deleteTaskForm.action = `/task/${task.id}`;
                    markCompletedForm.action = `/task/${task.id}/complete`;

                    // Show the modal
                    modal.style.display = 'block';
                })
                .then(console.log(task));
        });
    });
});
