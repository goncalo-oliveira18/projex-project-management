function searchHandler() {
    const resultsContainer = document.getElementById('results-container');
    const searchInput = document.getElementById('search-input');
    const data = JSON.parse(this.responseText);

    currentRequest -= 1;

    if (currentRequest === 0) {
        resultsContainer.innerHTML = '';
        if (data.projects.length === 0) {
            resultsContainer.innerHTML = `<p>No results found for "${searchInput.value}".</p>`;
        } else {
            data.projects.forEach(project => {
                resultsContainer.innerHTML += `<li class="search-result">
                                                    <a href="/project/${project.id}">
                                                        <p class="result-name">${project.name}</p>
                                                        <p class="result-description">${project.description}</p>
                                                    </a>
                                                </li>`;
            });
        }
    }
}