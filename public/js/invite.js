document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('invite-user-form').addEventListener('submit', function (event) {
        event.preventDefault(); // Prevent the default form submission

        const form = event.target;
        const formData = new FormData(form);

        const xhr = new XMLHttpRequest();
        xhr.open('POST', form.action, true);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

        xhr.onload = function () {
            if (!xhr.errors) {
                resetForm(form);
                console.log(xhr)
                const response = JSON.parse(xhr.responseText);
                createToastNotification(true, response.message);
            } else if (xhr.status === 422) {
                const response = JSON.parse(xhr.responseText);
                if (response.errors) {
                    showValidationErrors(form, response.errors);
                }
            } else {
                console.error('An unexpected error occurred:', xhr.responseText);
            }
        };

        xhr.send(formData);
    });

});