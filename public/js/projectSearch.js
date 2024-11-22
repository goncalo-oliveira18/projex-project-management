let currentRequest = 0;

document.addEventListener('DOMContentLoaded', function () {
    let debounceTimer;
    const searchInput = document.getElementById('project-search');
    const resultsContainer = document.getElementById('results-container');
    const searchAjaxUrl = resultsContainer.getAttribute('data-url');
    const searchForm = document.getElementById('search-form');

    searchInput.addEventListener('input', function () {
        const search = searchInput.value;

        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            if (search.length > 0) {
                currentRequest += 1;
                console.log(currentRequest);
                sendAjaxRequest('get', `${searchAjaxUrl}?search=${encodeURIComponent(search)}`, {}, searchHandler);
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

function searchHandler() {
    const resultsContainer = document.getElementById('results-container');
    const searchInput = document.getElementById('project-search');
    const data = JSON.parse(this.responseText);

    currentRequest -= 1;
    console.log(currentRequest);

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