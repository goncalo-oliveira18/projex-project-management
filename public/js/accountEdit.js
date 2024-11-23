document.addEventListener('DOMContentLoaded', function () {
    const profileTabs = document.getElementById('profile-tabs-container');
    const tabs = document.querySelectorAll('.profile-tab-button');
    const forms = document.querySelectorAll('.profile-tab-content form');

    const activeTab = document.getElementById('activeTab').dataset.activeTab;

    if(profileTabs.getAttribute('data-adminView') == '1'){
        profileTabs.remove();
    }
    else{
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
    }
    
});
document.addEventListener("DOMContentLoaded", () => {
    const fileInput = document.getElementById('file-input');
    const fileNameDisplay = document.getElementById('file-name');

    fileInput.addEventListener('change', () => {
        if (fileInput.files.length > 0) {
            fileNameDisplay.textContent = `Selected file: ${fileInput.files[0].name}`;
        } else {
            fileNameDisplay.textContent = ''; 
        }
    });
});
