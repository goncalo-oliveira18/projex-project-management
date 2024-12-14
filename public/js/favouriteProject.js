document.addEventListener('DOMContentLoaded', function () {
    const notFavouriteButtons = document.querySelectorAll('.not-favorite-project > b');
    const favouriteButtons = document.querySelectorAll('.favorite-project > b');

    const handleFavouriteClick = function (e) {
        e.preventDefault();
        e.stopPropagation();
        const favourite = this;
        sendAjaxRequest('put', `/project/${favourite.parentElement.getAttribute('data-id')}/addToFavorites`, {}, function () {
            location.reload()
        });
    };

    const handleNotFavouriteClick = function (e) {
        e.preventDefault();
        e.stopPropagation();
        const notFavourite = this;
        sendAjaxRequest('put', `/project/${notFavourite.parentElement.getAttribute('data-id')}/removeFromFavorites`, {}, function () {
            location.reload()
        });
    };

    notFavouriteButtons.forEach(favourite => {
        favourite.addEventListener('click', handleFavouriteClick);
    });

    favouriteButtons.forEach(favourite => {
        favourite.addEventListener('click', handleNotFavouriteClick);
    })
});