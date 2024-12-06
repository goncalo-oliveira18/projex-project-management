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

        if (resultsContainer.childElementCount >= 10) {
            resultsContainer.innerHTML += `<a class="allResultsButton">
                                                    <p>See all results</p>
                                                </a>`;
            const allResultsButton = resultsContainer.querySelector('.allResultsButton')
            if (allResultsButton) {
                allResultsButton.addEventListener('click', (e) => {
                    e.preventDefault();
                    const search = searchInput.value;

                    if (search === '') {
                        window.location.href = window.location.origin + window.location.pathname;
                    }
                    else {
                        window.location.href = `${window.location.pathname}?search=${encodeURIComponent(search)}`;
                    }
                })
            }
        }
    }

    const clearInput = document.getElementById('clear-input');
    const searchForm = document.getElementById('search-form');

    // Show or hide the clear button based on input value
    searchInput.addEventListener('input', () => {
        clearInput.style.display = searchInput.value ? 'block' : 'none';
    });

    // Clear the input and trigger a search when the clear button is clicked
    clearInput.addEventListener('click', () => {
        searchInput.value = '';
        clearInput.style.display = 'none';

        // Trigger search with empty input
        searchForm.submit();
    });
});
