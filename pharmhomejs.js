function askPassword(redirectUrl) {
    const password = prompt("Enter the password:");
    if (password === "pharm123") {
        window.location.href = redirectUrl;
    } else {
        alert("Incorrect password! Try again.");
    }
}
