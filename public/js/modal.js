document.addEventListener('DOMContentLoaded', function () {
    let isMouseDownInside = false; // Tracks if the click started inside the modal
    let isDraggingOverModal = false; // Tracks if the mouse dragged over the modal during selection
    let isMouseDown = false; // Tracks whether the mouse is currently pressed

    const modalContents = document.getElementsByClassName("modal-content");

    // Detect when the mouse is pressed
    window.addEventListener('mousedown', () => {
        isMouseDown = true; // Mouse is pressed
    });

    // Detect when the mouse is released
    window.addEventListener('mouseup', (event) => {
        isMouseDown = false; // Mouse is released

        // Only close the modal if the click didn't start inside the modal or the mouse wasn't dragged over the modal (while down)
        if (!isMouseDownInside && !isDraggingOverModal) {
            const modal = event.target.closest('.modal');
            if (modal && modal.style.display !== 'none') {
                const closeButton = modal.querySelector('.close-modal');
                if (closeButton) {
                    // Simulate a click on the close button to close the modal
                    closeButton.click();
                }
                else modal.style.display = 'none';
            }
        }
        // Reset flags after mouseup
        isMouseDownInside = false;
        isDraggingOverModal = false;
    });

    Array.from(modalContents).forEach((modalContent) => {
        // Detect when the mouse is dragged over the modal content (only if the mouse is down)
        modalContent.addEventListener('mouseover', () => {
            if (isMouseDown && !isMouseDownInside) {
                isDraggingOverModal = true;
            }
        });

        // Detect if the click starts inside the modal content
        modalContent.addEventListener('mousedown', () => {
            isMouseDownInside = true;
        });
    });
});
