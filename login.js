document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const togglePasswordButton = document.getElementById('toggle-password');

    togglePasswordButton.addEventListener('click', function() {
        // Check the current type of the input field and toggle
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text'; // Change to text to show password
            this.textContent = '👁️‍🗨️'; // Change the button text/icon to indicate visibility
        } else {
            passwordInput.type = 'password'; // Change back to password to hide
            this.textContent = '👁️'; // Change the button text/icon to indicate hidden
        }
    });
});
