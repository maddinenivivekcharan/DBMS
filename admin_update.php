<?php
include 'dbconnect.php';

$message = "";
$user_data = null;

// Fetch details when a username is entered and submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['fetch_username'])) {
    $username = isset($_POST['username']) ? trim($_POST['username']) : null;
    if ($username) {
        // Fetch user details
        $sql = "SELECT l.username, l.password, p.Name, p.Gender, p.Ethnicity, pd.Disease_ID, pd.Diagnosis_Date, 
               g.GeneName, g.Chromosome, g.GeneSequence
        FROM login l
        JOIN patient p ON l.login_id = p.Patient_ID
        JOIN patient_disease pd ON p.Patient_ID = pd.Patient_ID
        JOIN gene g ON g.Gene_ID = pd.Disease_ID
        WHERE l.username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user_data = $result->fetch_assoc();
        } else {
            $message = "No details found for the entered username.";
        }
    } else {
        $message = "Please enter a username.";
    }
}

// Update details when the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_details'])) {
    $username = isset($_POST['username']) ? trim($_POST['username']) : null;
    $password = isset($_POST['password']) ? trim($_POST['password']) : null;

    $patientName = isset($_POST['patient_name']) ? trim($_POST['patient_name']) : null;
    $patientGender = isset($_POST['patient_gender']) ? trim($_POST['patient_gender']) : null;
    $patientEthnicity = isset($_POST['patient_ethnicity']) ? trim($_POST['patient_ethnicity']) : null;

    $diseaseID = isset($_POST['disease_id']) ? intval($_POST['disease_id']) : null;
    $diagnosisDate = isset($_POST['diagnosis_date']) ? date('Y-m-d', strtotime($_POST['diagnosis_date'])) : null;

    $geneName = isset($_POST['gene_name']) ? trim($_POST['gene_name']) : null;
    $chromosome = isset($_POST['chromosome']) ? trim($_POST['chromosome']) : null;
    $geneSequence = isset($_POST['gene_sequence']) ? trim($_POST['gene_sequence']) : null;

    // Fetch the login_id based on the username
    $sql = "SELECT login_id FROM login WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $login_id = $row['login_id'];

        // Update all related records
        $sql1 = "UPDATE login SET password=? WHERE login_id=?";
        $stmt1 = $conn->prepare($sql1);
        $stmt1->bind_param("si", $password, $login_id);

        $sql2 = "UPDATE patient SET Name=?, Gender=?, Ethnicity=? WHERE Patient_ID=?";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->bind_param("sssi", $patientName, $patientGender, $patientEthnicity, $login_id);

        $sql3 = "UPDATE patient_disease SET Disease_ID=?, Diagnosis_Date=? WHERE Patient_ID=?";
        $stmt3 = $conn->prepare($sql3);
        $stmt3->bind_param("isi", $diseaseID, $diagnosisDate, $login_id);

        $sql4 = "UPDATE gene SET GeneName=?, Chromosome=?, GeneSequence=? WHERE Gene_ID=?";
        $stmt4 = $conn->prepare($sql4);
        $stmt4->bind_param("sssi", $geneName, $chromosome, $geneSequence, $login_id);

        if ($stmt1->execute() && $stmt2->execute() && $stmt3->execute() && $stmt4->execute()) {
            $message = "Details updated successfully!";
        } else {
            $message = "Error updating details.";
        }
    } else {
        $message = "No user found with the entered username.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Update - User Management</title>
    <link rel="stylesheet" href="admin_update.css">
    <style>
        .button-container {
            display: flex;
            gap: 20px; /* Space between buttons */
            margin-top: 20px; /* Space above the button container */
            justify-content: center;
        }

        .button-container button {
            padding: 10px 15px;
            font-size: 16px;
            cursor: pointer;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .button-container button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Admin - Manage User Details</h1>
        <form method="post">
            <label>Username:</label>
            <input type="text" name="username" required>
            <button type="submit" name="fetch_username">Fetch Details</button>
        </form>

        <?php if ($user_data): ?>
            <form method="post">
                <input type="hidden" name="username" value="<?php echo $user_data['username']; ?>">
                <label>Password:</label>
                <input type="text" name="password" value="<?php echo $user_data['password']; ?>">

                <label>Name:</label>
                <input type="text" name="patient_name" value="<?php echo $user_data['Name']; ?>">

                <label>Gender:</label>
                <input type="text" name="patient_gender" value="<?php echo $user_data['Gender']; ?>">

                <label>Ethnicity:</label>
                <input type="text" name="patient_ethnicity" value="<?php echo $user_data['Ethnicity']; ?>">

                <label>Disease ID:</label>
                <input type="number" name="disease_id" value="<?php echo $user_data['Disease_ID']; ?>">

                <label>Diagnosis Date:</label>
                <input type="date" name="diagnosis_date" value="<?php echo $user_data['Diagnosis_Date']; ?>">

                <label>Gene Name:</label>
                <input type="text" name="gene_name" value="<?php echo $user_data['GeneName']; ?>">

                <label>Chromosome:</label>
                <input type="text" name="chromosome" value="<?php echo $user_data['Chromosome']; ?>">

                <label>Gene Sequence:</label>
                <textarea name="gene_sequence"><?php echo $user_data['GeneSequence']; ?></textarea>

                <button type="submit" name="update_details">Update Details</button>
            </form>

            <!-- Buttons for navigation -->
            <div class="button-container">
                <button onclick="location.href='test.php'">Add/View Lab Test</button>
                <button onclick="location.href='med_update.php'">Add/View Medical History</button>
                <button onclick="location.href='response_add.php'">Add/View Drug Response</button>
            </div>
        <?php endif; ?>

        <?php if ($message): ?>
            <p><?php echo $message; ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
