document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('country').addEventListener('change', function () {
        const publicToken = document.querySelector('meta[name="public-token"]').getAttribute('content');
        const countryId = this.value;
        const citySelect = document.getElementById('city');
        citySelect.innerHTML = '<option value="">Select a city</option>';
        citySelect.disabled = true;
    
        if (!countryId) return;
    
        const xhr = new XMLHttpRequest();
        xhr.open('GET', `/api/get-cities/${countryId}?public_token=${publicToken}`, true);
        xhr.setRequestHeader('Accept', 'application/json');
    
        xhr.onload = function () {
            if (xhr.status === 200) {
                const cities = JSON.parse(xhr.responseText);
                citySelect.innerHTML = '<option value="">Select a city</option>';
                cities.forEach(city => {
                    const option = document.createElement('option');
                    option.value = city.id;
                    option.textContent = city.name;
                    citySelect.appendChild(option);
                });
                if (countryId === document.getElementById('country').value) {
                    citySelect.disabled = false; // Enable the city dropdown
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
    });
    
});
