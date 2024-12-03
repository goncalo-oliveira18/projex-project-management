function openTaskModal(task, taskId) {
    const resultsContainer = document.getElementById('results-container');

    const taskTitle = document.getElementById('taskTitleModal');
    const taskDescription = document.getElementById('taskDescriptionModal');
    const taskStartDate = document.getElementById('taskStartDateModal');
    const taskDeliveryDate = document.getElementById('taskDeliveryDateModal');
    const taskFinishDate = document.getElementById('taskFinishDateModal');
    const taskPriority = document.getElementById('taskPriorityModal');
    const taskPosition = document.getElementById('taskPositionModal');
    const taskAssignees = document.getElementById('taskAssigneesModal');

    const markCompletedForm = document.getElementById('markCompletedForm');
    const markIncompletedForm = document.getElementById('markIncompletedForm');
    const deleteTaskForm = document.getElementById('deleteTaskForm');
    const editTaskLink = document.getElementById('editTaskLink');
    const editName = document.getElementById('editTaskName');
    const editDescription = document.getElementById('editTaskDescription');
    const editDeliveryDate = document.getElementById('editTaskDeliveryDate');
    const editPriority = document.getElementById('editTaskPriority');

    const modal = document.getElementById('taskDetailsModal');
    const editModal = document.getElementById('editTaskModal');
    const editTaskForm = document.getElementById('editTaskForm');

    const viewUsersButton = document.getElementById('viewUsersButton');
    const viewUsersModal = document.getElementById('viewUsersModal');
    const usersList = document.getElementById('usersList');

    // Update basic task details
    taskTitle.textContent = task.name;
    taskDescription.textContent = task.description;
    taskStartDate.textContent = task.start_date;
    taskDeliveryDate.textContent = task.delivery_date || 'N/A';
    taskFinishDate.textContent = task.finish_date || 'N/A';
    taskPriority.textContent = task.priority;
    taskPosition.textContent = task.position;

    // Handle assignees

    taskAssignees.innerHTML = '';
    console.log(task);
    if (task.accounts && task.accounts.length > 0) {
        task.accounts.forEach(account => {
            const img = document.createElement('img');
            img.src = account.image_path;
            img.alt = account.name;
            img.className = "round-photo";
            img.title = account.name;
            taskAssignees.appendChild(img);
        });
    }else{
        const placeholder = document.createElement('p');
        placeholder.textContent = 'No assignees for this task.';
        placeholder.style.fontStyle = 'italic';
        taskAssignees.appendChild(placeholder);
    }
    // Handle finish/incomplete buttons visibility
    if (task.finish_date) {
        if(markCompletedForm) markCompletedForm.style.display = 'none';
        if(markIncompletedForm) markIncompletedForm.style.display = 'block';
    } else {
        const taskFinishDateWrapper = taskFinishDate.parentElement;
        taskFinishDateWrapper.style.display = 'none';
        if(markIncompletedForm) markIncompletedForm.style.display = 'none';
        if(markCompletedForm) markCompletedForm.style.display = 'block';
    }
    if(markCompletedForm) markCompletedForm.action = `/task/${taskId}/complete`;
    if(markIncompletedForm) markIncompletedForm.action = `/task/${taskId}/incomplete`;
    if(deleteTaskForm) deleteTaskForm.action = `/task/${taskId}/delete`;
    if(editName) editName.value = task.name;
    if(editDescription) editDescription.value = task.description;
    if(editDeliveryDate) editDeliveryDate.value = task.delivery_date;
    if(editPriority) editPriority.value = task.priority;

    if(editTaskForm) editTaskForm.action = `/task/${taskId}`;

    modal.style.display = 'block';
    resultsContainer.style.display = 'none';

    if(editTaskLink) editTaskLink.addEventListener('click', function () {
        modal.style.display = 'none';
        if(editModal) editModal.style.display = 'block';
    });

    viewUsersButton.replaceWith(viewUsersButton.cloneNode(true));
    const newViewUsersButton = document.getElementById('viewUsersButton');
    newViewUsersButton.addEventListener('click', function () {
        modal.style.display = 'none';
        viewUsersModal.style.display = 'block';

        usersList.innerHTML = '';

        fetch(`/task/${taskId}/users`)
            .then(response => response.json())
            .then(users => {
                if (users.length === 0) {
                    const noUsersItem = document.createElement('li');
                    noUsersItem.textContent = 'No users assigned to this task.';
                    usersList.appendChild(noUsersItem);
                } else {
                    users.forEach(user => {
                        const userItem = document.createElement('li');
                        userItem.textContent = `${user.name} - ${user.email}`;

                        //button to remove assigned user
                        const removeAssigned = document.createElement('button');
                        removeAssigned.textContent = 'Remove';

                        removeAssigned.addEventListener('click', function (){
                            fetch(`/task/${taskId}/removeAccount/${user.id}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                },
                            //body: formData,
                            })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        userItem.remove();

                                        if (!usersList.hasChildNodes()) {
                                            const noUsersItem = document.createElement('li');
                                            noUsersItem.textContent = 'No users assigned to this task.';
                                            usersList.appendChild(noUsersItem);
                                        }
                                    } else {
                                        alert('Failed to remove user.');
                                }
                                })
                                .catch(err => console.error('Error:', err));

                        });
                        userItem.appendChild(removeAssigned);
                        usersList.appendChild(userItem);
                    })
                }
            })
            .catch(err => console.error('Error fetching users:', err));

        //update taskId
        const assignForm = document.getElementById('assignNewUserForm');
        assignForm.action = `/task/${taskId}/assign-user`;
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('taskDetailsModal');
    const editModal = document.getElementById('editTaskModal');
    const closeModal = document.getElementById('closeModal');
    const closeEditModal = document.getElementById('closeEditModal');
    const taskLinks = document.querySelectorAll('.task-link');
    const editTaskForm = document.getElementById('editTaskForm');
    const createTaskForm = document.getElementById('createTaskForm');

    const createModal = document.getElementById('createModal');
    const taskTableLinks = document.querySelectorAll('.taskTable-link');
    const closeCreateModal = document.getElementById('closeCreateModal');

    //const viewUsersButton = document.getElementById('viewUsersButton');
    const viewUsersModal = document.getElementById('viewUsersModal');
    //const usersList = document.getElementById('usersList');
    const closeUsersModal = document.getElementById('closeViewUsersModal');

    closeModal.addEventListener('click', () => {
        modal.style.display = 'none';
    });

    if (closeEditModal) {
        closeEditModal.addEventListener('click', () => {
            editModal.style.display = 'none';
        });
    }

    if (closeCreateModal) {
        closeCreateModal.addEventListener('click', () => {
            createModal.style.display = 'none';
        });
    }
    closeUsersModal.addEventListener('click', () =>{
        viewUsersModal.style.display ='none';
    });


    function closeAllModals() {
        modal.style.display = 'none';
        if (closeEditModal) editModal.style.display = 'none';
        if (closeCreateModal) createModal.style.display = 'none';
        viewUsersModal.style.display = 'none';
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

            sendAjaxRequest('get', `/task/${taskId}`, {}, function () {
                const task = JSON.parse(this.responseText);
                openTaskModal(task, taskId);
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

    // Handle form submission for Create Task
    if (createTaskForm) createTaskForm.addEventListener('submit', function (e) {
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
                    resetForm(createTaskForm);
                }
            })
            .catch(err => console.error('Error:', err));
    });

    // Handle form submission for Edit Task
    if (editTaskForm) editTaskForm.addEventListener('submit', function (e) {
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
            return true
        }
        else {
            if (taskPositions.length > 1) taskPositions[1].remove();
            if (taskPositions.length > 0) taskPositions[0].remove();
            return false
        }
    }
}


function firstTaskHandler(data, taskPositions, dragSrcEl, dragDestEl) {
    const idSrc = data.id;

    if (dragDestEl.classList.contains('table-empty')) {
        const table = dragDestEl.parentElement.parentElement.firstElementChild.textContent;

        sendAjaxRequest('put', `/task/${idSrc}/change-position/${0}/${encodeURIComponent(table)}`, {}, function () {
            const data = JSON.parse(this.responseText);
            swapHandler(data, dragSrcEl, dragDestEl, false)
        });

        taskPositions[0].remove();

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
    const table = dragDestEl.parentElement.parentElement.firstElementChild.textContent;

    let after = false;
    if (taskPositions[1].classList.contains('over')) {
        posDest += 1;
        after = true;
    }

    sendAjaxRequest('put', `/task/${idSrc}/change-position/${posDest}/${encodeURIComponent(table)}`, {}, function () {
        const data = JSON.parse(this.responseText);
        swapHandler(data, dragSrcEl, dragDestEl, after)
    });

    taskPositions[1].remove();
    taskPositions[0].remove();
}

function swapHandler(data, dragSrcEl, dragDestEl, after) {
    if (data.success) {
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
    else {
        location.reload();
    }
}

