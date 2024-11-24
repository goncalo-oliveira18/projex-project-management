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
                                                    <a href="/account/manage/${user.id}">
                                                        <p class="result-name">${user.name}</p>
                                                        <p class="result-description">${user.email}</p>
                                                    </a>
                                                </li>`;
            });
        }
    }
}
