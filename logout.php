<?php
session_start(); // Start the session

// Check if the user is logging out
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    // Unset all of the session variables
    $_SESSION = array();

    // If it's desired to kill the session, also delete the session cookie.
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"], $params["secure"], $params["httponly"]
        );
    }

    // Finally, destroy the session.
    session_destroy();

    // Redirect to the login page or home page
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout Example</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
        }
        .button-container {
            margin: 20px;
        }
        button {
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h1>continue with logout</h1>
    <div class="button-container">
        <button id="logout-button" onclick="logout()">Logout</button>
    </div>

    <script>
        function logout() {
            if (confirm("Are you sure you want to logout?")) {
                // Redirect to the same page with logout action
                window.location.href = '?action=logout';
            }
        }
    </script>
</body>
</html>
