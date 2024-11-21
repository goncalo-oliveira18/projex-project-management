document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('taskDetailsModal');
    const editModal = document.getElementById('editTaskModal');
    const closeModal = document.getElementById('closeModal');
    const closeEditModal = document.getElementById('closeEditModal');
    const taskLinks = document.querySelectorAll('.task-link');
    const taskTitle = document.getElementById('taskTitleModal');
    const taskDescription = document.getElementById('taskDescriptionModal');
    const taskStartDate = document.getElementById('taskStartDateModal');
    const taskDeliveryDate = document.getElementById('taskDeliveryDateModal');
    const taskFinishDate = document.getElementById('taskFinishDateModal');
    const taskPriority = document.getElementById('taskPriorityModal');
    const taskPosition = document.getElementById('taskPositionModal');

    const markCompletedForm = document.getElementById('markCompletedForm');
    const markIncompletedForm = document.getElementById('markIncompletedForm');
    const deleteTaskForm = document.getElementById('deleteTaskForm');
    const editTaskLink = document.getElementById('editTaskLink');
    const editTaskForm = document.getElementById('editTaskForm');
    const editName = document.getElementById('editTaskName');
    const editDescription = document.getElementById('editTaskDescription');
    const editStartDate = document.getElementById('editTaskStartDate');
    const editDeliveryDate = document.getElementById('editTaskDeliveryDate');
    const editFinishDate = document.getElementById('editTaskFinishDate');
    const editPriority = document.getElementById('editTaskPriority');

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
                    console.log(taskPriority.textContent);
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
