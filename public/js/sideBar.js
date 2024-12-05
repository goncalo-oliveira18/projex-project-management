document.addEventListener('DOMContentLoaded', function () {
    const openSideBar = document.getElementById('open-side-bar')

    openSideBar.addEventListener('click', function (e) {
        e.preventDefault();
        openSideBar.parentElement.parentElement.parentElement.classList.toggle('open');
    });
});
