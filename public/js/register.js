function onChangeCountry(countrySelect) {
    countrySelect.oldvalue = countrySelect.value;
    fetchCities(countrySelect.value);
}

function updateCityId() {
    const citySelect = document.getElementById('city');
    const cityIdInput = document.getElementById('cityId');
    cityIdInput.value = citySelect.value;
}
    const countrySelect = document.getElementById('country');
    const citySelect = document.getElementById('city');

    function fetchCities(countryId) {
        const cityIdInput = document.getElementById('cityId');
        console.log("Fetching cities for countryId: ", countryId);
        console.log(cityIdInput.value);
        const selectedCityId = cityIdInput.value;
        // Clear the current city options and disable the city dropdown
        citySelect.innerHTML = '<option value="">Select a city</option>';
        citySelect.disabled = true;

        if (!countryId) return;

        const xhr = new XMLHttpRequest();
        xhr.open('GET', `/api/get-cities/${countryId}`, true);
        xhr.setRequestHeader('Accept', 'application/json');

        xhr.onload = function () {
            if (xhr.status === 200) {
                const cities = JSON.parse(xhr.responseText);
                citySelect.innerHTML = '<option value="">Select a city</option>';

                // Populate city options
                cities.forEach(city => {
                    const option = document.createElement('option');
                    option.value = city.id;
                    option.textContent = city.name;
                    citySelect.appendChild(option);
                });

                citySelect.disabled = false;
                if (selectedCityId) {
                    citySelect.value = selectedCityId;
                }

            } else {
                console.error('Error fetching cities:', xhr.statusText);
                citySelect.disabled = true;
            }
        };

        xhr.onerror = function () {
            console.error('Request error');
            citySelect.disabled = true;
        };

        xhr.send();
    }

    const selectedCountryId = countrySelect.value || countrySelect.oldvalue;
    if (selectedCountryId) {
        fetchCities(selectedCountryId);
    }

    countrySelect.addEventListener('change', function () {
        onChangeCountry(this);
    });
