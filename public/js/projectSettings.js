document.addEventListener('DOMContentLoaded', function() {
    const selects = document.querySelectorAll('.component-select');
    console.log(selects);
    function updateOptions() {
        // Get all selected values
        const selectedValues = Array.from(selects)
            .map(select => select.value)
            .filter(value => value !== 'none'); // Exclude "none"

        selects.forEach(select => {
            const options = select.querySelectorAll('option');
            options.forEach(option => {
                // Disable if the component is selected elsewhere
                option.disabled = option.value !== 'none' && option.value !== select.value && selectedValues.includes(option.value);
            });
        });
    }

    selects.forEach(select => {
        select.addEventListener('change', updateOptions);
    });

    updateOptions();
});