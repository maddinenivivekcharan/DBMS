<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Sanitize inputs to prevent SQL injection
    $username = $conn->real_escape_string($username);
    $password = $conn->real_escape_string($password);

    // Hash the password for security (assuming passwords are stored as hashes)
    $password_hashed = md5($password);

    // Query to check user credentials
    $sql = "SELECT role FROM project.test WHERE username = '$username' AND password = '$password_hashed'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        session_start();
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $row['role'];
        echo "Login successful!";
        // Redirect to dashboard or homepage
        header("Location: patientdata.html");
    } else {
        echo "Invalid username or password.";
    }
}
$conn->close();
?>