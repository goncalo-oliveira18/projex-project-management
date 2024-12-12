function showTab(tab) {
    let usersTab = document.getElementById("users-tab");
    let projectsTab = document.getElementById("projects-tab");
    let usersButton = document.querySelector('.admin-tab-button:nth-child(1)');
    let projectsButton = document.querySelector('.admin-tab-button:nth-child(2)');

    if (tab === 'users') {
        usersTab.style.display = "block";
        projectsTab.style.display = "none";
        usersButton.classList.add('active');
        projectsButton.classList.remove('active');
    } else {
        usersTab.style.display = "none";
        projectsTab.style.display = "block";
        projectsButton.classList.add('active');
        usersButton.classList.remove('active');
    }

    const url = new URL(window.location.href);
    url.searchParams.set('tab', tab);
    window.history.replaceState({}, '', url);
}
document.addEventListener('DOMContentLoaded', function () {
    // Função para alternar entre as Tabs

    function showTable(type) {
        var allUsers = document.getElementById("all_users");
        var blockedUsers = document.getElementById("blocked_users");
        var pagAll = document.getElementById("pag_all");
        var pagBlocked = document.getElementById("pag_blocked");

        if (type === 'all') {
            allUsers.style.display = "table";
            pagAll.style.display = "block";
            blockedUsers.style.display = "none";
            pagBlocked.style.display = "none";
        } else if (type === 'blocked') {
            allUsers.style.display = "none";
            pagAll.style.display = "none";
            blockedUsers.style.display = "table";
            pagBlocked.style.display = "block";
        }
        const url = new URL(window.location.href);
        url.searchParams.set('filter', type);
        window.history.replaceState({}, '', url);
    }


    window.onload = function () {
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab') || 'users'; // Define 'users' como padrão

        showTab(activeTab);


        const type = urlParams.get('filter') || 'all';
        showTable(type);

        const pagAllLinks = document.querySelectorAll('#pag_all a');
        const pagBlockedLinks = document.querySelectorAll('#pag_blocked a');
        pagAllLinks.forEach(link => {
            const url = new URL(link.href);
            url.searchParams.set('filter', 'all');
            link.href = url.toString();
        });

        pagBlockedLinks.forEach(link => {
            const url = new URL(link.href);
            url.searchParams.set('filter', 'blocked');
            link.href = url.toString();
        });

    };

    function loadTabContent(tabName) {
        const tabContent = document.getElementById('tab-content');
        fetch(`/admin?tab=${tabName}`)
            .then(response => response.text())
            .then(html => {
                tabContent.innerHTML = html;
            })
            .catch(error => console.error('Error loading tab:', error));
    }
});