function resetForm(form) {
    form.reset(); // Clear all inputs
    form.querySelectorAll('.error').forEach(error => error.remove()); // Remove error messages
}

function showValidationErrors(form, errors) {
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
    console.log(errors);
}

function setButtonRoles() {
    document.querySelectorAll('*[role="button"]').forEach(function(button) {
        button.setAttribute('tabIndex', '0');
        button.addEventListener('keyup', simulateClick);
    });
}

function simulateClick(e) {
    if(e.keyCode === 13 || e.keyCode === 32) {
        this.click();
    }
}

setButtonRoles();
