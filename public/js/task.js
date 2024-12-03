function openTaskModal(data, taskId) {
    const resultsContainer = document.getElementById('results-container');
    const taskTitles = document.querySelectorAll('.taskTitleModal');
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
    const viewDetailsLinks = document.querySelectorAll('.viewDetailsLink');
    const viewUsersLink = document.getElementById('viewUsersLink');
    const editTaskLink = document.getElementById('editTaskLink');
    const commentsLink = document.getElementById('commentsLink');
    const editName = document.getElementById('editTaskName');
    const editDescription = document.getElementById('editTaskDescription');
    const editDeliveryDate = document.getElementById('editTaskDeliveryDate');
    const editPriority = document.getElementById('editTaskPriority');

    const modal = document.getElementById('taskDetailsModal');
    const editModal = document.getElementById('editTaskModal');
    const editTaskForm = document.getElementById('editTaskForm');
    const commentForm = document.getElementById('commentForm');
    const viewUsersModal = document.getElementById('viewUsersModal');
    // Update basic task details
    taskTitles.forEach(taskTitle => {
        taskTitle.textContent = data.task.name;
    });
    taskDescription.textContent =  data.task.description;
    taskStartDate.textContent =  data.task.start_date;
    taskDeliveryDate.textContent =  data.task.delivery_date || 'N/A';
    taskFinishDate.textContent =  data.task.finish_date || 'N/A';
    taskPriority.textContent = data.task.priority;
    taskPosition.textContent = data.task.position;

    // Handle assignees

    taskAssignees.innerHTML = '';
    if (data.task.accounts && data.task.accounts.length > 0) {
        data.task.accounts.forEach(account => {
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
    if (data.task.finish_date) {
        if(markCompletedForm) markCompletedForm.style.display = 'none';
        if(markIncompletedForm) markIncompletedForm.style.display = 'block';
    } else {
        const taskFinishDateWrapper = taskFinishDate.parentElement;
        taskFinishDateWrapper.style.display = 'none';
        if(markIncompletedForm) markIncompletedForm.style.display = 'none';
        if(markCompletedForm) markCompletedForm.style.display = 'block';
    }

    //Populate the View Users Modal
    populateUsersModal(taskId, data.project_members, data.task.accounts);
    if(markCompletedForm) markCompletedForm.action = `/task/${taskId}/complete`;
    if(markIncompletedForm) markIncompletedForm.action = `/task/${taskId}/incomplete`;
    if(deleteTaskForm) deleteTaskForm.action = `/task/${taskId}/delete`;
    if(commentForm) commentForm.action = `/task/${taskId}/comment`;
    if(editName) editName.value = data.task.name;
    if(editDescription) editDescription.value = data.task.description;
    if(editDeliveryDate) editDeliveryDate.value = data.task.delivery_date;
    if(editPriority) editPriority.value = data.task.priority;

    if(editTaskForm) editTaskForm.action = `/task/${taskId}`;

    modal.style.display = 'block';
    resultsContainer.style.display = 'none';

    viewDetailsLinks.forEach(function(viewDetailsLink) {
        viewDetailsLink.addEventListener('click', function () {
            modal.style.display = 'block'; // Show the modal
            if(viewUsersModal) viewUsersModal.style.display = 'none'; // Hide the users modal if it exists
            if(commentsModal) commentsModal.style.display = 'none'; // Hide the comments modal if it exists
        });
    });
    if(viewUsersLink) viewUsersLink.addEventListener('click', function () {
        modal.style.display = 'none';
        if(viewUsersModal) viewUsersModal.style.display = 'block';
    });
    if(editTaskLink) editTaskLink.addEventListener('click', function () {
        modal.style.display = 'none';
        if(editModal) editModal.style.display = 'block';
    });
    if(commentsLink) commentsLink.addEventListener('click', function () {
        modal.style.display = 'none';
        if(commentsModal) commentsModal.style.display = 'block';
        // Scroll to the bottom of the comments container
        commentsContainer.scrollTop = commentsContainer.scrollHeight;

    });
    const pusherAppKey = '17c409875705a77f352c'; // Replace with your actual Pusher key
    const pusherCluster = 'eu'; // Replace with your Pusher cluster

    // Initialize Pusher
    const pusher = new Pusher(pusherAppKey, {
        cluster: pusherCluster,
        encrypted: true,
    });

    // Subscribe to the channel for task comments
    const channel = pusher.subscribe(`task-comments.${taskId}`);

    // Listen for the `new-comment` event
    channel.bind('new-comment', function (data) {
        console.log('New comment:', data);
        if (data.task_id == taskId) {
            // Add the new comment to the DOM
            const newCommentHtml = `
            <section class="forum-message">
                <div class="message-header">
                    <div class="account-info">
                        <img src="${data.account_image}" alt="Profile Picture" class="round-photo">
                        <p class="account-name">${data.account_name}</p>
                    </div>
                    <p class="message-date">${data.message_date}</p>
                </div>
                <div class="message-content">
                    <p>${data.message_content}</p>
                </div>
            </section>
        `;
            commentsContainer.innerHTML += newCommentHtml;
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('taskDetailsModal');
    const editModal = document.getElementById('editTaskModal');
    const closeModal = document.getElementById('closeModal');
    const closeViewUsersModal = document.getElementById('closeViewUsersModal');
    const closeEditModal = document.getElementById('closeEditModal');
    const taskLinks = document.querySelectorAll('.task-link');
    const editTaskForm = document.getElementById('editTaskForm');
    const createTaskForm = document.getElementById('createTaskForm');

    const createModal = document.getElementById('createModal');
    const taskTableLinks = document.querySelectorAll('.taskTable-link');
    const closeCreateModal = document.getElementById('closeCreateModal');

    const viewUsersModal = document.getElementById('viewUsersModal');
    const closeUsersModal = document.getElementById('closeViewUsersModal');

    const commentsModal = document.getElementById('commentsModal');
    const closeCommentsModal = document.getElementById('closeCommentsModal');

    const commentsContainer = document.getElementById('commentsContainer');
    closeModal.addEventListener('click', () => {
        modal.style.display = 'none';
    });

    if (closeViewUsersModal) {
        closeViewUsersModal.addEventListener('click', () => {
            viewUsersModal.style.display = 'none';
        });
    }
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
    if(closeUsersModal){
        closeUsersModal.addEventListener('click', () =>{
            viewUsersModal.style.display ='none';
        });
    }
    if(closeCommentsModal){
        closeCommentsModal.addEventListener('click', () =>{
            commentsModal.style.display ='none';
        });
    }


    function closeAllModals() {
        modal.style.display = 'none';
        if (closeViewUsersModal) viewUsersModal.style.display = 'none';
        if (closeCommentsModal) commentsModal.style.display = 'none';
        if (closeEditModal) editModal.style.display = 'none';
        if (closeCreateModal) createModal.style.display = 'none';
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
                const data = JSON.parse(this.responseText);
                openTaskModal(data, taskId);
                populateCommentsModal(data.comments);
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

    // Handle comment form submission
    commentForm.addEventListener('submit', event => {
        event.preventDefault();
        const formData = new FormData(commentForm);
        const xhr = new XMLHttpRequest();
        xhr.open('POST', commentForm.action, true);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
        xhr.setRequestHeader('Accept', 'application/json');

        xhr.onload = () => {
            try {
                const response = JSON.parse(xhr.responseText);
                if (xhr.status >= 200 && xhr.status < 300) {
                    if (response.errors) {
                        showValidationErrors(commentForm, response.errors);
                    } else {
                        const newCommentHtml = `
                        <section class="forum-message">
                            <div class="message-header">
                                <div class="account-info">
                                    <img src="${response.comment.account_image}" alt="Profile Picture" class="round-photo">
                                    <p class="account-name">${response.comment.account_name}</p>
                                </div>
                                <p class="message-date">${response.comment.message_date}</p>
                            </div>
                            <div class="message-content">
                                <p>${response.comment.message_content}</p>
                            </div>
                        </section>
                        `;
                        commentsContainer.innerHTML += newCommentHtml;
                        commentForm.reset();

                    }
                } else {
                    showValidationErrors(commentForm, response.errors);
                }
            } catch (e) {
                console.error('Error parsing server response:', xhr.responseText);
            }
        };

        xhr.onerror = () => {
            console.error('Network error.');
        };

        xhr.send(formData);
    });
    commentsContainer.scrollTop = commentsContainer.scrollHeight;

    // Handle dynamic updates by scrolling to the bottom when new messages are added
    const observer = new MutationObserver(() => {
        commentsContainer.scrollTop = commentsContainer.scrollHeight;
    });
    observer.observe(commentsContainer, { childList: true });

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
                firstTaskHandler(data.task, taskPositions, dragSrcEl, dragDestEl);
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
            secondTaskHandler(data.task, taskPositions, dragSrcEl, dragDestEl, idSrc)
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

function populateUsersModal(taskId, allUsers, assignedUsers) {
    const usersList = document.getElementById('usersList');
    usersList.innerHTML = ''; // Clear previous content

    allUsers.forEach(user => {
        const listItem = document.createElement('li');
        listItem.className = 'user-item';

        // Account Image
        const avatar = document.createElement('img');
        avatar.src = user.image_path || '/assets/account/defaultUser.png';
        avatar.alt = user.name;
        avatar.className = "round-photo";

        // User name
        const label = document.createElement('label');
        label.textContent = user.name;

        // Checkbox
        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.checked = assignedUsers.some(assigned => assigned.id === user.id);

        // Toggle assignment
        checkbox.addEventListener('change', () => {
            if (checkbox.checked) {
                assignUserToTask(taskId, user.id);
            } else {
                removeUserFromTask(taskId, user.id);
            }
        });

        // Append elements
        listItem.appendChild(avatar);
        listItem.appendChild(label);
        listItem.appendChild(checkbox);
        usersList.appendChild(listItem);
    });
}

function handleTaskAction(endpoint, method, payload, successMessage, errorMessage) {
    fetch(endpoint, {
        method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: payload ? JSON.stringify(payload) : null
    })
        .then(response => {
            if (!response.ok) throw new Error(errorMessage);
            return response.json();
        })
        .then(data => {
            createToastNotification(true, successMessage);
        })
        .catch(error => {
            console.error(error);
            createToastNotification(false, errorMessage);
        });
}

function assignUserToTask(taskId, userId) {
    const endpoint = `/task/${taskId}/assign-user`;
    const payload = { userId };
    const successMessage = 'User assigned successfully.';
    const errorMessage = 'Failed to assign user.';
    handleTaskAction(endpoint, 'POST', payload, successMessage, errorMessage);
}

function removeUserFromTask(taskId, userId) {
    const endpoint = `/task/${taskId}/removeAccount/${userId}`;
    const successMessage = 'User removed successfully.';
    const errorMessage = 'Failed to remove user.';
    handleTaskAction(endpoint, 'DELETE', null, successMessage, errorMessage);
}

function populateCommentsModal(comments) {
    commentsContainer.innerHTML = '';

    if (comments.length > 0) {
        comments.forEach(comment => {
            const commentSection = document.createElement('section');
            commentSection.className = 'message-item';

            const headerDiv = document.createElement('div');
            headerDiv.className = 'message-header';

            const accountInfoDiv = document.createElement('div');
            accountInfoDiv.className = 'account-info';

            const img = document.createElement('img');
            img.src = comment.image_path;
            img.alt = 'Profile Picture';
            img.className = 'round-photo';

            const nameP = document.createElement('p');
            nameP.className = 'account-name';
            nameP.textContent = comment.get_account.name;

            accountInfoDiv.appendChild(img);
            accountInfoDiv.appendChild(nameP);

            const dateP = document.createElement('p');
            dateP.className = 'message-date';
            dateP.textContent = new Date(comment.create_date).toLocaleString();

            headerDiv.appendChild(accountInfoDiv);
            headerDiv.appendChild(dateP);

            const contentDiv = document.createElement('div');
            contentDiv.className = 'message-content';

            const contentP = document.createElement('p');
            contentP.textContent = comment.content;

            contentDiv.appendChild(contentP);

            commentSection.appendChild(headerDiv);
            commentSection.appendChild(contentDiv);

            commentsContainer.appendChild(commentSection);
        });
    } else {
        const placeholder = document.createElement('p');
        placeholder.textContent = 'No comments available.';
        placeholder.style.fontStyle = 'italic';
        commentsContainer.appendChild(placeholder);
    }
    // Scroll to the bottom of the comments container
    console.log(commentsContainer.scrollHeight);
    console.log(commentsContainer.scrollTop);
    commentsContainer.scrollTop = commentsContainer.scrollHeight;


}


