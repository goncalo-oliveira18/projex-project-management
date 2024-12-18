document.addEventListener('DOMContentLoaded', function () {
    const openSideBar = document.getElementById('open-side-bar')
    const openSideBarMobile = document.getElementById('open-side-bar-mobile')

    openSideBar.addEventListener('click', function (e) {
        e.preventDefault();
        openSideBar.parentElement.parentElement.parentElement.classList.toggle('open');
    });
    openSideBarMobile.addEventListener('click', function (e) {
        e.preventDefault();
        openSideBar.parentElement.parentElement.parentElement.classList.toggle('open');
    });
});
