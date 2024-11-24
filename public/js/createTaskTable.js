document.addEventListener('DOMContentLoaded', function () {
    const createTaskTableModalLink = document.getElementsByClassName('create-task-table');
    const createTaskTableModal = document.getElementById('createTaskTableModal');
    const closeCreateTaskTableModalButton = document.getElementById('closeCreateTaskTableModal');
    const createTaskTableForm = document.getElementById('createTaskTableForm');

    // Open modal
    for (let i = 0; i < createTaskTableModalLink.length; i++) {
        createTaskTableModalLink[i].addEventListener('click', function (e) {
            e.preventDefault();
            createTaskTableModal.style.display = 'block';
        });
    }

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


    // Handle form submission for Edit Task
    createTaskTableForm.addEventListener('submit', function (e) {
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
                    showValidationErrors(createTaskTableForm, data.errors);
                } else {
                    location.reload();
                    setTimeout(() => {
                        alert(data.message);
                    },1000)
                    resetForm(createTaskTableForm);
                }
            })
            .catch(err => console.error('Error:', err));
    });
    
    
});