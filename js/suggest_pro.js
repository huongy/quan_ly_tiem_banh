document.addEventListener('DOMContentLoaded', function() {
    const closeBtn = document.getElementById('close-btn');
    const suggestionContainer = document.getElementById('suggestion-container');

    closeBtn.addEventListener('click', function() {
        suggestionContainer.classList.add('hidden');
    });
});

