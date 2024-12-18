function updateCityId() {
    const citySelect = document.getElementById('city');
    const cityIdInput = document.getElementById('cityId');
    cityIdInput.value = citySelect.value;
}
document.addEventListener('DOMContentLoaded', function () {
    const countrySelect = document.getElementById('country');
    const citySelect = document.getElementById('city');
    const userCountry = document.getElementById('user_country');
    const cityLabel = document.querySelector('label[for="city"]'); // Label for the city dropdown

    //Just show the cities dropdown if there is a country selected
    function toggleCityVisibility(show) {
        if (show) {
            citySelect.style.display = 'block';
            cityLabel.style.display = 'block';
        } else {
            citySelect.style.display = 'none';
            cityLabel.style.display = 'none';
        }
    }
    function onChangeCountry(countrySelect,) {
        countrySelect.oldvalue = countrySelect.value;
        const hasSelectedCountry = countrySelect.value !== '';
        toggleCityVisibility(hasSelectedCountry);
        fetchCities(countrySelect.value, countrySelect.value === userCountry.value);
    }

    function fetchCities(countryId, saveOldCity) {
        const cityIdInput = document.getElementById('cityId');
        let selectedCityId = null;
        if (saveOldCity) selectedCityId = cityIdInput.value;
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
                } else {
                    citySelect.value = "";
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

    let selectedCountryId = countrySelect.value || countrySelect.oldvalue;
    if (selectedCountryId == null) {
        selectedCountryId = "";
    }
    toggleCityVisibility(selectedCountryId !== '');
    if (selectedCountryId) {
        fetchCities(selectedCountryId, selectedCountryId === userCountry.value);
    }

    countrySelect.addEventListener('change', function () {
        onChangeCountry(this);
    });
});
