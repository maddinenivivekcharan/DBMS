<?php
session_start();
include 'dbconnect.php'; // Include the database connection file

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    if (empty($username) || empty($password) || empty($role)) {
        echo "<p style='color: red;'>All fields are required.</p>";
    } else {
        $stmt = $conn->prepare("SELECT user_id, password_hash, role_id FROM login WHERE username = ? AND role_id = (SELECT role_id FROM role WHERE role_name = ?)");
        $stmt->bind_param("ss", $username, $role);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($user_id, $hashed_password, $role_id);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                $_SESSION['user_id'] = $user_id;
                $_SESSION['role_id'] = $role_id;
                $_SESSION['username'] = $username;

                if ($role == 'doctor') {
                    header("Location: doctordashboard.php");
                } elseif ($role == 'patient') {
                    header("Location: patientdashboard.php");
                } elseif ($role == 'researcher') {
                    header("Location: researcherdashboard.php");
                }
                exit;
            } else {
                echo "<p style='color: red;'>Invalid password. Please try again.</p>";
            }
        } else {
            echo "<p style='color: red;'>No user found with that username and role. Please check and try again.</p>";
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
    <header class="login-header">
        <h1>Welcome to PharmaPredict: Personalized Medicine</h1>
    </header>
    <div class="login-container">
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
