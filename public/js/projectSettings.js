document.addEventListener('DOMContentLoaded', function() {
    const selects = document.querySelectorAll('.component-select');
    function updateOptions() {
        // Get all selected values
        const selectedValues = Array.from(selects)
            .map(select => select.value)
            .filter(value => value !== 'none'); // Exclude "none"

        selects.forEach(select => {
            const options = select.querySelectorAll('option');
            options.forEach(option => {
                // Disable if the component is selected elsewhere
                option.disabled = option.value !== 'none' && option.value !== select.value && selectedValues.includes(option.value);
            });
        });
    }

    selects.forEach(select => {
        select.addEventListener('change', updateOptions);
    });

    updateOptions();

    const editPermissionIcon = document.getElementById('edit-permission-icon');
    const permissionsForm = document.getElementById('permissions-form');
    const cancelPermissionsEdit = document.getElementById('cancel-permissions-edit');

    if (editPermissionIcon) {
        editPermissionIcon.addEventListener('click', function(event) {
            event.preventDefault();
            permissionsForm.style.display = 'block';
        });
    }

    if (cancelPermissionsEdit) {
        cancelPermissionsEdit.addEventListener('click', function() {
            permissionsForm.style.display = 'none';
        });
    }
});