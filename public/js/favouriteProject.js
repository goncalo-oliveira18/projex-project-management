document.addEventListener('DOMContentLoaded', function () {
    const notFavouriteButtons = document.querySelectorAll('.not-favorite-project');


    notFavouriteButtons.forEach(favourite => {
        const handleFavouriteClick = function (e) {
            e.preventDefault();
            sendAjaxRequest('put', `/project/${favourite.getAttribute('data-id')}/addToFavorites`, {}, function () {
                const data = JSON.parse(this.responseText);
                favouritesHandler(data, favourite, handleFavouriteClick);
            });
        };

        favourite.addEventListener('click', handleFavouriteClick);
    })
    function favouritesHandler(data, favourite, listener) {
        if (data.success) {
            favourite.removeEventListener('click', listener);
            favourite.classList.add('favorite-project');
            favourite.classList.remove('not-favorite-project');
        }
        createToastNotification(data.success, data.message);
    }
});