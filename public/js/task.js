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

let tasks = document.querySelectorAll('.taskList > *');

if (tasks) {
    tasks.forEach(function(task) {
        task.addEventListener('dragstart', handleDragStart);
        task.addEventListener('dragover', handleDragOver);
        task.addEventListener('dragenter', handleDragEnter);
        task.addEventListener('dragleave', handleDragLeave);
        task.addEventListener('dragend', handleDragEnd);
        task.addEventListener('drop', handleDrop);
    });

    let dragSrcEl

    function handleDragStart() {
        this.style.opacity = '0.2';
        dragSrcEl = this;
    }

    function handleDragEnd() {
        this.style.opacity = '';
        tasks.forEach(function (item) {
            item.classList.remove('over')
        })
    }

    function handleDragOver(e) {
        e.preventDefault();
        return false;
    }

    function handleDragEnter() {
        if (this.classList.contains('table-empty')) {
            if (this.getElementsByClassName('task-position').length === 0) {
                let taskPosition = document.createElement("div");
                taskPosition.classList.add('task-position');
                taskPosition.appendChild(document.createElement("p"));
                this.insertBefore(taskPosition, this.firstChild);
            }
        }
        else if (this.getElementsByClassName('task-position').length === 0 && dragSrcEl !== this) {
            let taskPositionBefore = document.createElement("div");
            let taskPositionAfter = document.createElement("div");
            taskPositionBefore.classList.add('task-position');
            taskPositionBefore.appendChild(document.createElement("p"));
            taskPositionAfter.classList.add('task-position');
            taskPositionAfter.appendChild(document.createElement("p"));
            this.appendChild(taskPositionBefore);
            this.appendChild(taskPositionAfter);
            this.insertBefore(taskPositionBefore, this.firstChild);
        }
    }

    function handleDragLeave(e) {
        if (e.currentTarget === this && !this.contains(e.relatedTarget)) {
            const taskPositions = this.getElementsByClassName('task-position');
            if (taskPositions.length > 1) taskPositions[1].remove();
            if (taskPositions.length > 0) taskPositions[0].remove();
        }
        else if (e.relatedTarget.classList.contains('task-position')) {
            e.relatedTarget.classList.add('over');
        }
        else if (e.relatedTarget.parentElement.classList.contains('task-position')) {
            e.relatedTarget.parentElement.classList.add('over');
        }
        else {
            this.firstElementChild.classList.remove('over');
            this.lastElementChild.classList.remove('over');
        }
    }

    function handleDrop(e) {
        e.stopPropagation() // stops the browser from redirecting.

        const taskPositions = this.getElementsByClassName('task-position');
        const dragDestEl = this;

        if (dragSrcEl !== this
        && ((this.classList.contains('task')
            && (taskPositions[0].classList.contains('over')
                || taskPositions[1].classList.contains('over')))
        || (this.classList.contains('table-empty')
                && (taskPositions[0].classList.contains('over'))))) {

            const taskId = dragSrcEl.getElementsByClassName('task-link')[0].getAttribute('data-id');

            sendAjaxRequest('get', `/task/${taskId}`, {}, function () {
                const data = JSON.parse(this.responseText);
                firstTaskHandler(data, taskPositions, dragSrcEl, dragDestEl);
            });
        }
        return false
    }
}


function firstTaskHandler(data, taskPositions, dragSrcEl, dragDestEl) {
    const idSrc = data.id;

    if (dragDestEl.classList.contains('table-empty')) {
        const posTable = [...document.getElementById('taskTables').children].indexOf(dragDestEl.parentElement.parentElement) + 1;
        console.log(posTable)
        const url = id_by_posUrl.replace(':pos', posTable);

        sendAjaxRequest('get', `${url}`, {}, function () {
            const data = JSON.parse(this.responseText);

            sendAjaxRequest('post', `/task/${idSrc}/change-position/${1}/${data.table_id}`, {}, function () {
                const data = JSON.parse(this.responseText);
                swapHandler(data, dragSrcEl, dragDestEl, false)
            });

            taskPositions[0].remove();
        });

    }
    else {
        const taskId = dragDestEl.getElementsByClassName('task-link')[0].getAttribute('data-id');

        sendAjaxRequest('get', `/task/${taskId}`, {}, function () {
            const data = JSON.parse(this.responseText);
            secondTaskHandler(data, taskPositions, dragSrcEl, dragDestEl, idSrc)
        });
    }
}

function secondTaskHandler(data, taskPositions, dragSrcEl, dragDestEl, idSrc) {
    let posDest = data.position;
    const posTable = data.task_table;

    let after = false;
    if (taskPositions[1].classList.contains('over')) {
        posDest += 1;
        after = true;
    }

    sendAjaxRequest('post', `/task/${idSrc}/change-position/${posDest}/${posTable}`, {}, function () {
        const data = JSON.parse(this.responseText);
        swapHandler(data, dragSrcEl, dragDestEl, after)
    });

    taskPositions[1].remove();
    taskPositions[0].remove();
}

function swapHandler(data, dragSrcEl, dragDestEl, after) {
    if (data.success) {
        console.log(dragSrcEl);
        console.log(dragDestEl);
        if (dragSrcEl.parentElement.childElementCount === 1) {
            let taskEmpty = document.createElement("li");
            let text = document.createElement("p");
            text.innerText = "No tasks available in this table.";
            taskEmpty.classList.add('table-empty');
            taskEmpty.appendChild(text);
            taskEmpty.addEventListener('dragstart', handleDragStart);
            taskEmpty.addEventListener('dragover', handleDragOver);
            taskEmpty.addEventListener('dragenter', handleDragEnter);
            taskEmpty.addEventListener('dragleave', handleDragLeave);
            taskEmpty.addEventListener('dragend', handleDragEnd);
            taskEmpty.addEventListener('drop', handleDrop);
            dragSrcEl.parentElement.append(taskEmpty);
        }
        if (after) dragDestEl.parentElement.insertBefore(dragSrcEl, dragDestEl.nextElementSibling);
        else dragDestEl.parentElement.insertBefore(dragSrcEl, dragDestEl);
        if (dragDestEl.classList.contains('table-empty')) dragDestEl.remove();
    }
    console.log(data);
}

