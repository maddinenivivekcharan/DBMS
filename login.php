<?php
session_start();
include 'dbconnect.php'; // Include the database connection file

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    // Map the selected role to the corresponding role_id
    $role_id = null;
    if ($role === 'doctor') {
        $role_id = 1;
    } elseif ($role === 'patient') {
        $role_id = 2;
    } elseif ($role === 'researcher') {
        $role_id = 3;
    }

    // Validate the inputs
    if (empty($username) || empty($password) || empty($role_id)) {
        $error_message = "All fields are required.";
    } else {
        // Prepare SQL statement to check for the user with the selected role_id
        $stmt = $conn->prepare("SELECT login_id, password FROM login WHERE username = ? AND role_id = ?");
        if (!$stmt) {
            die("Error preparing statement: " . $conn->error);
        }
        
        $stmt->bind_param("si", $username, $role_id);
        $stmt->execute();
        $stmt->store_result();

        // Check if user exists
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($user_id, $stored_password);
            $stmt->fetch();

            // Verify password directly since it’s stored as plain text
            if ($password === $stored_password) { // Plain text comparison
                // Set session variables for successful login
                $_SESSION['login_id'] = $user_id;
                $_SESSION['role_id'] = $role_id;
                $_SESSION['username'] = $username;

                // Redirect user based on their role
                if ($role_id == 1) {
                    header("Location: doctordashboard.php");
                } elseif ($role_id == 2) {
                    header("Location: patientdashboard.php");
                } elseif ($role_id == 3) {
                    header("Location: researcherdashboard.php");
                }
                exit;
            } else {
                $error_message = "Invalid password. Please try again.";
            }
        } else {
            $error_message = "No user found with that username and role. Please check and try again.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacogenomics Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="login-container">
        <header>
            <h1>Welcome to PharmaPredict: Personalized Medicine</h1>
            <img src="loginpic.jpg" alt="Logo" class="logo" style="height: 40px; width: 40px;">
        </header>
        
        <?php if (isset($error_message)): ?>
            <p style="color: red;"><?= htmlspecialchars($error_message) ?></p>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="input-group">
                <label for="username">Username or Email</label>
                <input type="text" name="username" id="username" placeholder="Enter your username or email" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Enter your password" required>
                <button type="button" id="toggle-password">👁️</button>
            </div>
            <div class="input-group">
                <label for="role">Select Role</label>
                <select name="role" id="role" required>
                    <option value="">--Select Role--</option>
                    <option value="doctor">Doctor</option>
                    <option value="patient">Patient</option>
                    <option value="researcher">Researcher</option>
                </select>
            </div>
            <div class="remember-me">
                <input type="checkbox" id="remember-me" name="remember-me">
                <label for="remember-me">Remember Me</label>
            </div>
            <button type="submit" class="login-button">Login</button>
            <a href="#" class="forgot-password">Forgot Password?</a>
        </form>
        
        <footer>
            <p>New here? <a href="#">Create an account</a></p>
            <p><a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
        </footer>
    </div>

    <script src="login.js"></script>
</body>
</html>
