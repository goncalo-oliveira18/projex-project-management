document.addEventListener('DOMContentLoaded', function () {
    const notFavouriteButtons = document.querySelectorAll('.not-favorite-project > b');


    notFavouriteButtons.forEach(favourite => {
        const handleFavouriteClick = function (e) {
            e.preventDefault();
            sendAjaxRequest('put', `/project/${favourite.parentElement.getAttribute('data-id')}/addToFavorites`, {}, function () {
                const data = JSON.parse(this.responseText);
                favouritesHandler(data, favourite, handleFavouriteClick);
            });
        };

        favourite.addEventListener('click', handleFavouriteClick);
    })
    function favouritesHandler(data, favourite, listener) {
        if (data.success) {
            favourite.removeEventListener('click', listener);
            favourite.parentElement.classList.remove('not-favorite-project');
            const copy = favourite.parentElement.parentElement.cloneNode(true);
            favourite.parentElement.classList.add('favorite-project');
            copy.firstElementChild.firstElementChild.remove();
            document.querySelector('.tab-content.Fav').appendChild(copy);
        }
        createToastNotification(data.success, data.message);
    }
});