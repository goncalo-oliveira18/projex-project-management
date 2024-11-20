
document.addEventListener('DOMContentLoaded', function () {
    let currentController = null;
    const searchInput = document.getElementById('project-search');
    const resultsContainer = document.getElementById('results-container');
    const searchAjaxUrl = resultsContainer.getAttribute('data-url');
    const searchForm = document.getElementById('search-form');

    searchInput.addEventListener('input', function () {
        const query = searchInput.value;

        if (currentController) {
            currentController.abort();
        }
        currentController = new AbortController();

        if (query.length > 0) {
            fetch(`${searchAjaxUrl}?query=${encodeURIComponent(query)}`,{signal: currentController.signal})
            .then(response => response.json())
            .then(data => {
                resultsContainer.innerHTML = '';
                if (data.projects.length === 0) {
                    resultsContainer.innerHTML = `<p>No results found for "${query}".</p>`;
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
            }).catch(error => {
                if (error.name !== 'AbortError') {
                    console.error('Error fetching data:', error);
                }
            });
        } else {
            resultsContainer.innerHTML = '';
        }
    });

    // Prevent page reload on form submission
    searchForm.addEventListener('submit', function (event) {
        event.preventDefault();
        const query = searchInput.value;

        if (currentController) {
            currentController.abort();
        }
        currentController = new AbortController();

        window.history.pushState({}, '', `?query=${encodeURIComponent(query)}`);
        resultsContainer.innerHTML = '<p>Searching...</p>';

        fetch(`${searchAjaxUrl}?query=${encodeURIComponent(query)}`,{signal: currentController.signal})
        .then(response => response.json())
        .then(data => {
            resultsContainer.innerHTML = '';
            if (data.projects.length === 0) {
                resultsContainer.innerHTML = `<p>No results found for "${query}".</p>`;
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
        }).catch(error => {
            if (error.name !== 'AbortError') {
                console.error('Error fetching data:', error);
            }
        });
    });
});