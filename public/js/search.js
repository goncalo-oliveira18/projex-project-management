let currentRequest = 0;

document.addEventListener('DOMContentLoaded', function () {
    let debounceTimer;
    const searchInput = document.querySelector('#search-input');
    const filterSelect = document.querySelector('#filter-select'); // Optional filter
    const resultsContainer = document.querySelector('#results-container');
    const searchAjaxUrl = resultsContainer?.getAttribute('data-url');
    const searchForm = document.querySelector('#search-form');
    const clearInput = document.querySelector('#clear-input');
    const tabs = document.querySelectorAll('.tab'); // Tab elements

    if (filterSelect) filterSelect.addEventListener('change', function () {
        document.getElementById('search-form').submit();
    });

    if (!searchInput || !resultsContainer || !searchAjaxUrl) return;

    const urlParams = new URLSearchParams(window.location.search);
    const activeTabFromUrl = urlParams.get('tab'); // Get the 'tab' parameter from the URL

    if (activeTabFromUrl) {
        const activeTabRadio = document.querySelector(`#${activeTabFromUrl}`);
        if (activeTabRadio) {
            activeTabRadio.checked = true; // Set the tab as checked based on URL
        }
    }

    const getActiveTab = () => {
        const activeRadio = document.querySelector('.tab:checked'); // Find the checked radio button
        return activeRadio ? activeRadio.id : null; // Return the ID of the active radio button
    };


    const fetchResults = () => {
        const search = searchInput.value;
        const filter = filterSelect?.value || ''; // Use an empty string if filter is absent
        const activeTab = getActiveTab();
        if (search.length === 0) {
            resultsContainer.innerHTML = ''; // Clear results if search is empty
            return;
        }

        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            currentRequest += 1;
            const query = `?search=${encodeURIComponent(search)}${filter ? `&filter=${encodeURIComponent(filter)}` : ''}${activeTab ? `&tab=${encodeURIComponent(activeTab)}` : ''}`;
            sendAjaxRequest('get', `${searchAjaxUrl}${query}`, {}, searchHandler);
        }, 500);
    };

    searchInput.addEventListener('input', fetchResults);
    filterSelect?.addEventListener('change', fetchResults); // Handle filter changes if present

    function searchResults(){
        const search = searchInput.value.trim(); // Ensure no trailing spaces
        const filter = filterSelect?.value || ''; // Get the filter value if it exists
        const activeTab = getActiveTab();
        const queryParams = new URLSearchParams();

        if (search) queryParams.set('search', search); // Add search query only if it's not empty
        if (filter) queryParams.set('filter', filter); // Add filter if it exists
        if (activeTab) queryParams.set('tab', activeTab); // Add tab if it exists
        // Redirect with the query parameters
        window.location.href = `${window.location.pathname}?${queryParams.toString()}`;
    }
    searchForm?.addEventListener('submit', function (event) {
        event.preventDefault();
        searchResults();
    });

    searchInput.addEventListener('focus', () => {
        resultsContainer.style.display = 'block';
    });

    document.addEventListener('mousedown', (event) => {
        if (!resultsContainer.contains(event.target) && event.target !== searchInput) {
            resultsContainer.style.display = 'none';
        }
    });

    clearInput?.addEventListener('click', () => {
        searchInput.value = '';
        if (filterSelect) filterSelect.value = '';
        resultsContainer.innerHTML = '';
        clearInput.style.display = 'none';
        searchResults();
    });

    // Toggle clear button visibility based on input
    searchInput.addEventListener('input', () => {
        clearInput.style.display = searchInput.value ? 'block' : 'none';
    });

    // Tab functionality
    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            // Check if the radio button is checked
            if (tab.checked) {
                // Trigger search immediately after tab change
                const activeRadio = document.querySelector('.tab:checked');
                searchResults();

            }
        });
    });
});
