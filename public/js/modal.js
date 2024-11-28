document.addEventListener('DOMContentLoaded', function () {
    let closeModal = false;

    window.addEventListener('click', (event) => {
        console.log(event.target.classList.contains("modal"));
    })
    // Detect when the mouse is pressed
    window.addEventListener('mousedown', (event) => {
        if (event.target.classList.contains("modal")) closeModal = true;
    });

    // Detect when the mouse is released
    window.addEventListener('mouseup', (event) => {
        if (event.target.classList.contains("modal") && closeModal) {
            if (event.target.style.display !== 'none') {
                event.target.style.display = 'none';
            }
        }
        closeModal = false;
    });
});
