document.addEventListener('DOMContentLoaded', function () {
    const notFavouriteButtons = document.querySelectorAll('.not-favorite-project > b');
    const favouriteButtons = document.querySelectorAll('.favorite-project > b');

    const handleFavouriteClick = function (e) {
        e.preventDefault();
        const favourite = this;
        sendAjaxRequest('put', `/project/${favourite.parentElement.getAttribute('data-id')}/addToFavorites`, {}, function () {
            const data = JSON.parse(this.responseText);
            favouritesHandler(data, favourite, handleFavouriteClick);
        });
    };

    const handleNotFavouriteClick = function (e) {
        e.preventDefault();
        const notFavourite = this;
        sendAjaxRequest('put', `/project/${notFavourite.parentElement.getAttribute('data-id')}/removeFromFavorites`, {}, function () {
            const data = JSON.parse(this.responseText);
            favouritesHandler(data, notFavourite, handleNotFavouriteClick);
        });
    };

    notFavouriteButtons.forEach(favourite => {
        favourite.addEventListener('click', handleFavouriteClick);
    });

    favouriteButtons.forEach(favourite => {
        favourite.addEventListener('click', handleNotFavouriteClick);
    })

    function favouritesHandler(data, favourite, listener) {
        let newListener = handleFavouriteClick;
        let rem = 'favorite-project';
        let add = 'not-favorite-project';
        let remove = true;

        if (favourite.parentElement.classList.contains('not-favorite-project')) {
            remove = false;
            newListener = handleNotFavouriteClick;
            rem = 'not-favorite-project';
            add = 'favorite-project';
            const copy = favourite.parentElement.parentElement.cloneNode(true);
            document.querySelector('.tab-content.Fav').appendChild(copy);
        }
        if (data.success) {
            const id = favourite.parentElement.getAttribute('data-id');
            let my = document.querySelector(`.tab-content.My div[data-id = "${id}"] > b`)
            let pub = document.querySelector(`.tab-content.Pub div[data-id = "${id}"] > b`)
            let archived = document.querySelector(`.tab-content.Archived div[data-id = "${id}"] > b`)
            let fav = document.querySelector(`.tab-content.Fav div[data-id = "${id}"] > b`)
            if (my) {
                my.removeEventListener('click', listener);
                my.addEventListener('click', newListener);
                my.parentElement.classList.remove(rem);
                my.parentElement.classList.add(add);
            }
            if (pub) {
                pub.removeEventListener('click', listener);
                pub.addEventListener('click', newListener);
                pub.parentElement.classList.remove(rem);
                pub.parentElement.classList.add(add);
            }
            if (archived) {
                archived.removeEventListener('click', listener);
                archived.addEventListener('click', newListener);
                archived.parentElement.classList.remove(rem);
                archived.parentElement.classList.add(add);
            }
            if (fav) {
                if (remove) {
                    fav.parentElement.parentElement.remove();
                }
                else {
                    fav.removeEventListener('click', listener);
                    fav.addEventListener('click', newListener);
                    fav.parentElement.classList.remove(rem);
                    fav.parentElement.classList.add(add);
                }
            }
        }
        createToastNotification(data.success, data.message);
    }
});