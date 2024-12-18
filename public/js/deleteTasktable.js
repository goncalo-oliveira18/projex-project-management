document.querySelectorAll('.remove-task-table').forEach(button => {
    button.addEventListener('submit', function (e) {
        e.preventDefault()
        e.stopPropagation()
        sendAjaxRequest('delete', `${button.action}`, {}, function () {
            location.reload()
        });
    });
});