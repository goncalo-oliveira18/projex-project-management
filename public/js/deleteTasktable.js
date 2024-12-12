document.querySelectorAll('.remove-task-table').forEach(button => {
    button.addEventListener('click', function () {
        const taskTableId = this.dataset.id;

        if (confirm('Are you sure you want to remove this task table?')) {
            fetch(`/taskTables/${taskTableId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
            })
                .then(response => {
                    if (response.ok) {
                        this.closest('.taskTable').remove();
                        location.reload();
                    } else {
                        location.reload();
                    }
                })
                .catch(error => console.error('Error:', error));
        }
    });
});