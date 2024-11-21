
document.addEventListener('DOMContentLoaded', function () {
    let debounceTimer;
    let currentController = null;
    const searchInput = document.getElementById('project-search');
    const resultsContainer = document.getElementById('results-container');
    const searchAjaxUrl = resultsContainer.getAttribute('data-url');
    const searchForm = document.getElementById('search-form');

    searchInput.addEventListener('input', function () {
        const search = searchInput.value;

        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            if (currentController) {
                currentController.abort();
            }
            currentController = new AbortController();

            if (search.length > 0) {
                fetch(`${searchAjaxUrl}?search=${encodeURIComponent(search)}`, {signal: currentController.signal})
                    .then(response => response.json())
                    .then(data => {
                        resultsContainer.innerHTML = '';
                        if (data.projects.length === 0) {
                            resultsContainer.innerHTML = `<p>No results found for "${search}".</p>`;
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
        }, 500);
    });

    // Prevent page reload on form submission
    searchForm.addEventListener('submit', function (event) {
        event.preventDefault();

        const search = searchInput.value;

        if (search === '') {
            window.location.href = window.location.origin + window.location.pathname;
        }
        else {
            window.location.href = `${window.location.pathname}?search=${encodeURIComponent(search)}`;
        }
    });

    searchInput.addEventListener('focus', function () {
        resultsContainer.style.display = 'block';
    });

    searchInput.addEventListener('blur', () => {
        resultsContainer.style.display = 'none';
    });
});