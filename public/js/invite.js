document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('invite-user-form').addEventListener('submit', function (event) {
        event.preventDefault();

        const form = event.target;
        const formData = new FormData(form);

        const xhr = new XMLHttpRequest();
        xhr.open('POST', form.action, true);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

        xhr.onload = function () {
            const response = JSON.parse(xhr.responseText);

            if (xhr.status === 200) {
                resetForm(form);
                createToastNotification(true, response.message);
            } else if (xhr.status === 422) {
                if (response.errors) {
                    showValidationErrors(form, response.errors);
                }
            } else {
                console.error('An unexpected error occurred:', xhr.responseText);
                createToastNotification(false, 'An unexpected error occurred. Please try again.');
            }
        };

        xhr.onerror = function () {
            console.error('Network error occurred.');
            createToastNotification(false, 'A network error occurred. Please try again.');
        };

        xhr.send(formData);
    });
});
