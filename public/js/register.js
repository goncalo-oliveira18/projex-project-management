function updateCityId() {
    const citySelect = document.getElementById('city');
    const cityIdInput = document.getElementById('cityId');
    cityIdInput.value = citySelect.value;
}
document.addEventListener('DOMContentLoaded', function () {
    const countrySelect = document.getElementById('country');
    const citySelect = document.getElementById('city');
    const userCountry = document.getElementById('user_country');

    function onChangeCountry(countrySelect,) {
        countrySelect.oldvalue = countrySelect.value;
        fetchCities(countrySelect.value, countrySelect.value === userCountry.value);
    }

    function fetchCities(countryId, saveOldCity) {
        const cityIdInput = document.getElementById('cityId');
        console.log("Fetching cities for countryId: ", countryId);
        console.log(cityIdInput.value);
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
                citySelect.innerHTML = '<option value="default">Select a city</option>';

                // Populate city options
                cities.forEach(city => {
                    const option = document.createElement('option');
                    option.value = city.id;
                    option.textContent = city.name;
                    citySelect.appendChild(option);
                });

                citySelect.disabled = false;
                if (selectedCityId) {
                    console.log("selected city id: ", selectedCityId);
                    citySelect.value = selectedCityId;
                } else {
                    citySelect.value = "default";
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
        console.log("selected country id: ", selectedCountryId);
        console.log("user country id: ", userCountry);
        fetchCities(selectedCountryId, selectedCountryId === userCountry.value);
    }

    countrySelect.addEventListener('change', function () {
        onChangeCountry(this);
    });
});
