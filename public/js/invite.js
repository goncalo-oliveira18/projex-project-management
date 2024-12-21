document.addEventListener('DOMContentLoaded', function () {
    const inputField = document.getElementById('username-email');
    const suggestionsBox = document.getElementById('suggestions');

    if (!inputField || !suggestionsBox) return;
    
    inputField.addEventListener('input', function () {
        const query = inputField.value.trim().toLowerCase(); 
        if (query.length > 0) {
            sendAjaxRequest('GET', `/search-users?query=${query}`, {}, function () {
                const data = JSON.parse(this.responseText); 

                suggestionsBox.innerHTML = '';

                if (data.length > 0) {
                    suggestionsBox.style.display = 'block';
                    data.forEach(user => {
                        const userNameLower = user.name.toLowerCase(); 
                        const userEmailLower = user.email.toLowerCase(); 

                        if ((userNameLower === 'unknown' || userEmailLower === 'unknown') || 
                            !(userNameLower.includes(query) || userEmailLower.includes(query))) {
                            return;
                        }

                        if (userNameLower.includes(query) || userEmailLower.includes(query)) {
                            const suggestion = document.createElement('div');
                            suggestion.classList.add('suggestion-item');
                            suggestion.textContent = `${user.name} (${user.email})`;

                            suggestion.addEventListener('click', () => {
                                inputField.value = user.email; 
                                suggestionsBox.innerHTML = ''; 
                                suggestionsBox.style.display = 'none'; 
                            });

                            suggestionsBox.appendChild(suggestion);
                        }
                    });
                    

                } else {
                    suggestionsBox.innerHTML = '<div class="no-results">No users found</div>';
                    suggestionsBox.style.display = 'block';
                }
            }, true);
        } else {
            suggestionsBox.style.display = 'none';
            suggestionsBox.innerHTML = '';
        }
    });

    document.addEventListener('click', function (e) {
        if (!suggestionsBox.contains(e.target) && e.target !== inputField) {
            suggestionsBox.style.display = 'none';
            suggestionsBox.innerHTML = '';
        }
    });
});
