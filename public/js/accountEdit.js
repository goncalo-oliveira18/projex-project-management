document.addEventListener("DOMContentLoaded", () => {
    const fileInput = document.getElementById('file-input');
    const fileNameDisplay = document.getElementById('file-name');
    const profilePhoto = document.querySelector('.profile-photo img');

    fileInput.addEventListener('change', () => {
        if (fileInput.files && fileInput.files[0]) {
            const file = fileInput.files[0];
            fileNameDisplay.textContent = `Selected file: ${file.name}`;
            const reader = new FileReader();
            reader.onload = (event) => {
                profilePhoto.src = event.target.result;
            };
            reader.readAsDataURL(file);
        } else {
            fileNameDisplay.textContent = '';
        }
    });
});
