const getActiveTab = () => {
    const activeRadio = document.querySelector('.tab:checked'); // Find the checked radio button
    return activeRadio ? activeRadio.id : null; // Return the ID of the active radio button
};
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

    const tab = getActiveTab();
    if(tab !== "tabPub" && tab !== "tabArchived"){
        notFavouriteButtons.forEach(favourite => {
            favourite.addEventListener('click', handleFavouriteClick);
        });

        favouriteButtons.forEach(favourite => {
            favourite.addEventListener('click', handleNotFavouriteClick);
        })
    }
});