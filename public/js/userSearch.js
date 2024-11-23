
document.addEventListener('DOMContentLoaded', function () {
    const usersForm = document.getElementById('users-form');
    const searchInput = document.getElementById('search-input');
    usersForm.addEventListener('submit', function (event) {
        event.preventDefault();

        const search = searchInput.value;

        if (search === '') {
            window.location.href = window.location.origin + window.location.pathname;
        } else {
            window.location.href = `${window.location.pathname}?search=${encodeURIComponent(search)}`;
        }
    });
});

function searchHandler() {
    const resultsContainer = document.getElementById('results-container');
    const searchInput = document.getElementById('search-input');
    const data = JSON.parse(this.responseText);

    currentRequest -= 1;
    console.log(currentRequest);

    if (currentRequest === 0) {
        resultsContainer.innerHTML = '';
        if (data.users.length === 0) {
            resultsContainer.innerHTML = `<p>No results found for "${searchInput.value}".</p>`;
        } else {
            data.users.forEach(user => {
                resultsContainer.innerHTML += `<li class="search-result">
                                                    <a href="/user/${user.id}">
                                                        <p class="result-name">${user.name}</p>
                                                        <p class="result-description">${user.email}</p>
                                                    </a>
                                                </li>`;
            });
        }
    }
}