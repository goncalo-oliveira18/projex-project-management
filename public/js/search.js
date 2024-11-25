let currentRequest = 0;

document.addEventListener('DOMContentLoaded', function () {
    let debounceTimer;
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        const resultsContainer = document.getElementById('results-container');
        const searchAjaxUrl = resultsContainer.getAttribute('data-url');
        const searchForm = document.getElementById('search-form');

        searchInput.addEventListener('input', function () {
            const search = searchInput.value;

            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                if (search.length > 0) {
                    currentRequest += 1;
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

        document.addEventListener('mousedown', (event) => {
            if (resultsContainer.style.display !== 'none' && !resultsContainer.contains(event.target) && event.target !== searchInput) {
                resultsContainer.style.display = 'none';
            }
        });
    }
});