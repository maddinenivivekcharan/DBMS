<?php
include 'dbconnect.php'; // Include your database connection script

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form inputs with validation
    $username = isset($_POST['username']) ? trim($_POST['username']) : null;
    $password = isset($_POST['password']) ? trim($_POST['password']) : null;
    $role_id = isset($_POST['role_id']) ? intval($_POST['role_id']) : null;

    $patientName = isset($_POST['patient_name']) ? trim($_POST['patient_name']) : null;
    $patientGender = isset($_POST['patient_gender']) ? trim($_POST['patient_gender']) : null;
    $patientEthnicity = isset($_POST['patient_ethnicity']) ? trim($_POST['patient_ethnicity']) : null;

    $diseaseID = isset($_POST['disease_id']) ? intval($_POST['disease_id']) : null;
    $diagnosisDate = isset($_POST['diagnosis_date']) ? date('Y-m-d', strtotime($_POST['diagnosis_date'])) : null;

    $geneName = isset($_POST['gene_name']) ? trim($_POST['gene_name']) : null;
    $chromosome = isset($_POST['chromosome']) ? trim($_POST['chromosome']) : null;
    $geneSequence = isset($_POST['gene_sequence']) ? trim($_POST['gene_sequence']) : null;

    // Validate required fields
    if (!$username || !$password || !$role_id) {
        $message = "Username, password, and role are required.";
    } else {
        // Insert into login table
        $sql1 = "INSERT INTO login (username, password, role_id) VALUES ('$username', '$password', '$role_id')";
        if ($conn->query($sql1) === TRUE) {
            $loginID = $conn->insert_id; // Get the last inserted ID from login

            // Insert into patient table and ensure Patient_ID matches Login_ID
            $sql2 = "INSERT INTO patient (Patient_ID, Name, Gender, Ethnicity) VALUES ('$loginID', '$patientName', '$patientGender', '$patientEthnicity')";
            if ($conn->query($sql2) === TRUE) {
                // Insert into patient disease table
                $sql3 = "INSERT INTO patient_disease (Patient_ID, Disease_ID, Diagnosis_Date) VALUES ('$loginID', '$diseaseID', '$diagnosisDate')";
                $conn->query($sql3);

                // Insert into gene table (Gene_ID is auto-incremented)
                $sql4 = "INSERT INTO gene (GeneName, Chromosome, GeneSequence) VALUES ('$geneName', '$chromosome', '$geneSequence')";
                $conn->query($sql4);

                $message = "Registration successful!";
            } else {
                $message = "Error inserting into patient table: " . $conn->error;
            }
        } else {
            $message = "Error inserting into login table: " . $conn->error;
        }
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <!-- Link to the external CSS file -->
    <link rel="stylesheet" href="admin_reg.css">
</head>
<body>
    <div class="form-container">
        <h1>Admin Registration Form</h1>
        <?php
        if (isset($message)) {
            echo "<p class='message'>" . htmlspecialchars($message) . "</p>";
        }
        ?>
        <form action="" method="post">
            <h3>Login Information</h3>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <label for="role_id">Role ID:</label>
            <select id="role_id" name="role_id" required>
                <option value="">--Select Role--</option>
                <option value="1">Doctor</option>
                <option value="2">Patient</option>
                <option value="3">Researcher</option>
            </select>

            <h3>Patient Information</h3>
            <label for="patient_name">Name:</label>
            <input type="text" id="patient_name" name="patient_name">
            <label for="patient_gender">Gender:</label>
            <input type="text" id="patient_gender" name="patient_gender">
            <label for="patient_ethnicity">Ethnicity:</label>
            <input type="text" id="patient_ethnicity" name="patient_ethnicity">

            <h3>Patient Disease Information</h3>
            <label for="disease_id">Disease ID:</label>
            <input type="number" id="disease_id" name="disease_id" required>
            <label for="diagnosis_date">Diagnosis Date:</label>
            <input type="date" id="diagnosis_date" name="diagnosis_date">

            <h3>Gene Information</h3>
            <label for="gene_name">Gene Name:</label>
            <input type="text" id="gene_name" name="gene_name" required>
            <label for="chromosome">Chromosome:</label>
            <input type="text" id="chromosome" name="chromosome" required>
            <label for="gene_sequence">Gene Sequence:</label>
            <textarea id="gene_sequence" name="gene_sequence" required></textarea>

            <!-- Register Button -->
            <button type="submit">Register</button>

            <!-- Update Button -->
            <button type="button" class="update-btn" onclick="window.location.href='admin_update.php';">Update</button>
        </form>
    </div>
</body>
</html>
