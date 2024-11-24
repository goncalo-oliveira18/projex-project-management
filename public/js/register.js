document.addEventListener('DOMContentLoaded', function () {
    // Now it's safe to access the meta tag
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    document.getElementById('country').addEventListener('change', function() {
        const countryId = this.value;
        const citySelect = document.getElementById('city');
        citySelect.innerHTML = '<option value="">Select a city</option>';
        citySelect.disabled = true;

        if (!countryId) return;

        // Fetch cities for the selected country with authentication token
        fetch(`/api/get-cities/${countryId}`, {
            method: 'GET',
            headers: {
                'X-XSRF-TOKEN': csrfToken, // Pass CSRF token for authentication if using Sanctum
                'Accept': 'application/json', // Expect JSON response
            },
        })
        .then(response => response.json())
        .then(cities => {
            // Populate the city dropdown with received data
            citySelect.innerHTML = '<option value="">Select a city</option>';
            cities.forEach(city => {
                const option = document.createElement('option');
                option.value = city.id;
                option.textContent = city.name;
                citySelect.appendChild(option);
            });
            if (countryId === document.getElementById('country').value) citySelect.disabled = false; // Enable the city dropdown
        })
        .catch(error => {
            console.error('Error fetching cities:', error);
            citySelect.disabled = true;
        });
    });
});
