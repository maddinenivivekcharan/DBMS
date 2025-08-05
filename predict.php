<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Debug: Print the $_POST array
    echo "<h2>Debugging</h2>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";

    if (isset($_POST['disease_id']) && isset($_POST['allele']) && isset($_POST['effect'])) {
        $disease_id = $_POST['disease_id'];
        $allele = $_POST['allele'];
        $effect = $_POST['effect'];

        // Debug: Print received inputs
        echo "<h2>Received Inputs</h2>";
        echo "<p>Disease ID: $disease_id</p>";
        echo "<p>Allele: $allele</p>";
        echo "<p>Effect: $effect</p>";

        // Execute Python script with inputs
        $command = escapeshellcmd("python3 drug_response_system.py $disease_id '$allele' '$effect'");
        $output = shell_exec($command);

        // Debug: Check for errors in Python execution
        if ($output === null) {
            echo "<h2>Error</h2>";
            echo "<p>Python script failed to execute. Check the command and Python environment.</p>";
        } else {
            echo "<h2>Prediction Result</h2>";
            echo "<pre>$output</pre>";
        }
    } else {
        echo "<h2>Error</h2>";
        echo "<p>Please fill out the form correctly.</p>";
    }
} else {
    echo "<h2>Error</h2>";
    echo "<p>Invalid request method. Please submit the form.</p>";
}
?>
