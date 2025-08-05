<?php
// Enable error reporting for debugging (optional for development)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection details
$servername = "localhost";
$username = "root";  // Replace with your database username
$password = "vsl123";      // Replace with your database password
$dbname = "pharmogene"; // Replace with your database name

// Create a new MySQLi connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}

// Optional: Display a message indicating successful connection
// echo "Connected successfully";

// Close the connection at the end of each script if necessary
// $conn->close();
?>
