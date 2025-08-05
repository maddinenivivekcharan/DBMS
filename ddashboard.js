document.addEventListener('DOMContentLoaded', () => {
    const userIcon = document.getElementById('user-icon');
    const usernameDisplay = document.getElementById('username-display');

    userIcon.addEventListener('click', () => {
        usernameDisplay.style.display = 
            usernameDisplay.style.display === 'none' ? 'inline' : 'none';
    });
});
