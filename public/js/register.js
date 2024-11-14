document.getElementById('country').addEventListener('change', function() {
    const countryId = this.value;
    const citySelect = document.getElementById('city');

    if (!countryId) {
        citySelect.innerHTML = '<option value="">Select a city</option>';
        citySelect.disabled = true;
        return;
    }

    // Fetch cities for the selected country
    fetch(`/get-cities/${countryId}`)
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
            citySelect.disabled = false; // Enable the city dropdown
        })
        .catch(error => {
            console.error('Error fetching cities:', error);
            console.log(response)
            citySelect.disabled = true;
        });
});
