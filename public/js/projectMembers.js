document.addEventListener('DOMContentLoaded', function () {
    const editIcon = document.getElementById('editCoordinatorIcon');
    const changeSection = document.getElementById('change-coordinator-section');

    if (editIcon) {
        editIcon.addEventListener('click', function (event) {
            event.preventDefault();
            changeSection.style.display = changeSection.style.display === 'none' ? 'block' : 'none';
        });
    }
    const newCoordinatorSelect = document.getElementById('new-coordinator');
    const changeCoordinatorForm = document.getElementById('change-coordinator-form');
    const projectContainer = document.getElementById('project-container');
    const projectId = projectContainer.getAttribute('data-project-id');

    const updateFormAction = () => {
        const selectedCoordinatorId = newCoordinatorSelect.value;

        const newAction = `/project/${projectId}/changeCoordinator/${selectedCoordinatorId}`;
        changeCoordinatorForm.action = newAction;
    };

    updateFormAction();

    newCoordinatorSelect.addEventListener('change', updateFormAction);
});
