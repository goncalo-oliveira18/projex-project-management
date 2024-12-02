document.addEventListener('DOMContentLoaded', function () {
    const profileTabs = document.getElementById('profile-tabs-container');
    const tabs = document.querySelectorAll('.profile-tab-button');
    const forms = document.querySelectorAll('.profile-tab-content form');

    const activeTab = document.getElementById('activeTab').dataset.activeTab;

    tabs.forEach(tab => {
        tab.classList.remove('active');
        const targetForm = document.getElementById(tab.dataset.tab);
        if (tab.dataset.tab === activeTab) {
            tab.classList.add('active');
            targetForm.classList.add('active');
        } else {
            targetForm.classList.remove('active');
        }

        // Add event listeners for tab clicks
        tab.addEventListener('click', function () {
            tabs.forEach(t => t.classList.remove('active'));
            forms.forEach(form => form.classList.remove('active'));

            tab.classList.add('active');
            const activeForm = document.getElementById(tab.dataset.tab);
            activeForm.classList.add('active');
        });
    });
    
});
document.addEventListener("DOMContentLoaded", () => {
    const fileInput = document.getElementById('file-input');
    const fileNameDisplay = document.getElementById('file-name');
    const profilePhoto = document.querySelector('.profile-photo img');

    fileInput.addEventListener('change', () => {
        if (fileInput.files && fileInput.files[0]) {
            const file = fileInput.files[0];
            fileNameDisplay.textContent = `Selected file: ${file.name}`;
            const reader = new FileReader();
            reader.onload = (event) => {
                profilePhoto.src = event.target.result;
            };
            reader.readAsDataURL(file);
        } else {
            fileNameDisplay.textContent = '';
        }
    });
});
