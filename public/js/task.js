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
    const editPriority = document.getElementById('editTaskPriority');

    const createModal = document.getElementById('createModal');
    const taskTableLinks = document.querySelectorAll('.taskTable-link');
    const closeCreateModal = document.getElementById('closeCreateModal');

    closeModal.addEventListener('click', () => {
        modal.style.display = 'none';
    });

    closeEditModal.addEventListener('click', () => {
        editModal.style.display = 'none';
    });

    closeCreateModal.addEventListener('click', () => {
        createModal.style.display = 'none';
    });

    function closeAllModals() {
        modal.style.display = 'none';
        editModal.style.display = 'none';
        createModal.style.display = 'none';
    }
    
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { // Check if the 'Escape' key is pressed
            closeAllModals();
        }
    });
    
    taskLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const taskId = this.dataset.id;

            fetch(`/task/${taskId}`)
                .then(response => response.json()) 
                .then(task => {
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
                        const taskFinishDateWrapper = taskFinishDate.parentElement;
                        taskFinishDateWrapper.style.display = 'none';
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

    taskTableLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const taskTableId = this.dataset.id;
            createModal.style.display = 'block';
            createTaskForm.action = `/taskTable/${taskTableId}/storeTask`;

        });
    })

    function showValidationErrors(form, errors) {
        // Clear previous errors
        form.querySelectorAll('.error').forEach(error => error.remove());
        for (let field in errors) {
            const input = form.querySelector(`[name="${field}"]`);
            if (input) {
                const error = document.createElement('span');
                error.className = 'error';
                error.textContent = errors[field][0];
                input.parentNode.appendChild(error);
            }
        }
    }

    function resetForm(form) {
        form.reset(); // Clear all inputs
        form.querySelectorAll('.error').forEach(error => error.remove()); // Remove error messages
    }

    // Handle form submission for Create Task
    createTaskForm.addEventListener('submit', function (e) {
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
                    showValidationErrors(createTaskForm, data.errors);
                } else {
                    //Refresh the page
                    location.reload();
                    setTimeout(() => {
                        alert(data.message);
                    },1000)
                    resetForm(createTaskForm);
                }
            })
            .catch(err => console.error('Error:', err));
    });

    // Handle form submission for Edit Task
    editTaskForm.addEventListener('submit', function (e) {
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
                    showValidationErrors(editTaskForm, data.errors);
                } else {
                    location.reload();
                    setTimeout(() => {
                        alert(data.message);
                    },1000)
                    resetForm(editTaskForm);
                }
            })
            .catch(err => console.error('Error:', err));
    });
});
