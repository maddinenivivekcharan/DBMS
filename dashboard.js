document.getElementById("logout-button").addEventListener("click", function() {
    if (confirm("Are you sure you want to logout?")) {
        window.location.href = "logout.php";
    }
});
