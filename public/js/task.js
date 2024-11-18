document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('taskDetailsModal');
    const editModal = document.getElementById('editTaskModal');
    const closeModal = document.getElementById('closeModal');
    const closeEditModal = document.getElementById('closeEditModal');
    const taskLinks = document.querySelectorAll('.task-link');
    const taskTitle = document.getElementById('taskTitle');
    const taskDescription = document.getElementById('taskDescription');
    const taskStartDate = document.getElementById('taskStartDate');
    const taskDeliveryDate = document.getElementById('taskDeliveryDate');
    const taskFinishDate = document.getElementById('taskFinishDate');
    const taskPriority = document.getElementById('taskPriority');
    const taskPosition = document.getElementById('taskPosition');

    const markCompletedForm = document.getElementById('markCompletedForm');
    const markIncompletedForm = document.getElementById('markIncompletedForm');
    const deleteTaskForm = document.getElementById('deleteTaskForm');
    const editTaskLink = document.getElementById('editTaskLink');
    const editTaskForm = document.getElementById('editTaskForm');
    const editName = document.getElementById('editName');
    const editDescription = document.getElementById('editDescription');
    const editStartDate = document.getElementById('editStartDate');
    const editDeliveryDate = document.getElementById('editDeliveryDate');
    const editFinishDate = document.getElementById('editFinishDate');
    const editPriority = document.getElementById('editPriority');

    closeModal.addEventListener('click', () => {
        modal.style.display = 'none';
    });

    closeEditModal.addEventListener('click', () => {
        editModal.style.display = 'none';
    });

    taskLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const taskId = this.dataset.id;

            fetch(`/task/${taskId}`)
                .then(response => response.json()) 
                .then(task => {
                    console.log('Task details:', task);

                    taskTitle.textContent = task.name;
                    taskDescription.textContent = task.description;
                    taskStartDate.textContent = task.start_date;
                    taskDeliveryDate.textContent = task.delivery_date || 'N/A';
                    taskFinishDate.textContent = task.finish_date || 'N/A';
                    taskPriority.textContent = task.priority;
                    taskPosition.textContent = task.position;

                    if (task.finish_date) {
                        markCompletedForm.style.display = 'none';
                        markIncompletedForm.style.display = 'block';
                    } else {
                        markIncompletedForm.style.display = 'none';
                        markCompletedForm.style.display = 'block'; 
                    }
                    markCompletedForm.action = `/task/${taskId}/complete`;
                    markIncompletedForm.action = `/task/${taskId}/incomplete`;
                    deleteTaskForm.action = `/task/${taskId}/delete`;
                    editName.value = task.name;
                    editDescription.value = task.description;
                    editStartDate.value = task.start_date;
                    editDeliveryDate.value = task.delivery_date;
                    editFinishDate.value = task.finish_date;
                    editPriority.value = task.priority;

                    editTaskForm.action = `/task/${taskId}`;

                    modal.style.display = 'block';

                    editTaskLink.addEventListener('click', function () {
                        modal.style.display = 'none';
                        editModal.style.display = 'block';
                    });
                })
                .catch(err => {
                    console.error('Error fetching task details:', err);
                });
        });
    });
});
