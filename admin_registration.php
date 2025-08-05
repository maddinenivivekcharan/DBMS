<?php
include 'dbconnect.php'; // Include your database connection script

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action_type = $_POST['action_type'] ?? ''; // Either 'add' or 'update'
    $entity_type = $_POST['entity_type'] ?? ''; // Either 'patient' or 'doctor'

    if ($entity_type === 'patient') {
        // Common fields for Patient
        $patientName = $_POST['patient_name'] ?? null;
        $patientGender = $_POST['patient_gender'] ?? null;
        $patientEthnicity = $_POST['patient_ethnicity'] ?? null;

        if ($action_type === 'add') {
            // Adding a new patient
            $username = $_POST['username'] ?? null;
            $password = $_POST['password'] ?? null;

            if ($username && $password) {
                $sql1 = "INSERT INTO login (username, password, role_id) VALUES ('$username', '$password', 2)";
                if ($conn->query($sql1) === TRUE) {
                    $loginID = $conn->insert_id; // Get the auto-generated login ID

                    $sql2 = "INSERT INTO patient (Patient_ID, Name, Gender, Ethnicity) VALUES ('$loginID', '$patientName', '$patientGender', '$patientEthnicity')";
                    if ($conn->query($sql2) === TRUE) {
                        $message = "New patient added successfully!";
                    } else {
                        $message = "Error inserting patient: " . $conn->error;
                    }
                } else {
                    $message = "Error inserting login: " . $conn->error;
                }
            }
        } elseif ($action_type === 'update') {
            // Updating existing patient
            $patientID = $_POST['patient_id'] ?? null;
            if ($patientID) {
                $sql = "UPDATE patient SET Name='$patientName', Gender='$patientGender', Ethnicity='$patientEthnicity' WHERE Patient_ID='$patientID'";
                if ($conn->query($sql) === TRUE) {
                    $message = "Patient details updated successfully!";
                } else {
                    $message = "Error updating patient: " . $conn->error;
                }
            } else {
                $message = "Patient ID is required for updating.";
            }
        }
    } elseif ($entity_type === 'doctor') {
        // Common fields for Doctor
        $doctorSpecialization = $_POST['doctor_specialization'] ?? null;

        if ($action_type === 'add') {
            // Adding a new doctor
            $username = $_POST['username'] ?? null;
            $password = $_POST['password'] ?? null;

            if ($username && $password) {
                $sql1 = "INSERT INTO login (username, password, role_id) VALUES ('$username', '$password', 1)";
                if ($conn->query($sql1) === TRUE) {
                    $loginID = $conn->insert_id; // Get the auto-generated login ID

                    $sql2 = "INSERT INTO doctor (Doctor_ID, Specialized_Disease) VALUES ('$loginID', '$doctorSpecialization')";
                    if ($conn->query($sql2) === TRUE) {
                        $message = "New doctor added successfully!";
                    } else {
                        $message = "Error inserting doctor: " . $conn->error;
                    }
                } else {
                    $message = "Error inserting login: " . $conn->error;
                }
            }
        } elseif ($action_type === 'update') {
            // Updating existing doctor
            $doctorID = $_POST['doctor_id'] ?? null;
            if ($doctorID) {
                $sql = "UPDATE doctor SET Specialized_Disease='$doctorSpecialization' WHERE Doctor_ID='$doctorID'";
                if ($conn->query($sql) === TRUE) {
                    $message = "Doctor details updated successfully!";
                } else {
                    $message = "Error updating doctor: " . $conn->error;
                }
            } else {
                $message = "Doctor ID is required for updating.";
            }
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
    <title>Admin Update/Add Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .form-container {
            max-width: 600px;
            margin: 0 auto;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            margin-bottom: 15px;
            padding: 8px;
            font-size: 14px;
        }
        button {
            padding: 10px 15px;
            font-size: 16px;
            cursor: pointer;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .message {
            color: green;
            font-weight: bold;
        }
        .hidden {
            display: none;
        }
    </style>
    <script>
        function toggleForm() {
            const actionType = document.getElementById("action_type").value;
            const entityType = document.getElementById("entity_type").value;

            // Show/Hide forms based on entity type
            document.getElementById("patient_form").classList.toggle("hidden", entityType !== "patient");
            document.getElementById("doctor_form").classList.toggle("hidden", entityType !== "doctor");

            // Show/Hide ID fields based on action type (Update requires ID)
            const patientIdField = document.getElementById("patient_id");
            const doctorIdField = document.getElementById("doctor_id");

            if (actionType === "add") {
                if (patientIdField) patientIdField.closest("div").classList.add("hidden");
                if (doctorIdField) doctorIdField.closest("div").classList.add("hidden");
                document.querySelector("#patient_form #login_fields").classList.remove("hidden");
                document.querySelector("#doctor_form #login_fields").classList.remove("hidden");
            } else if (actionType === "update") {
                if (patientIdField) patientIdField.closest("div").classList.remove("hidden");
                if (doctorIdField) doctorIdField.closest("div").classList.remove("hidden");
                document.querySelector("#patient_form #login_fields").classList.add("hidden");
                document.querySelector("#doctor_form #login_fields").classList.add("hidden");
            }
        }
    </script>
</head>
<body>
    <div class="form-container">
        <h1>Admin Update/Add Form</h1>
        <?php
        if (isset($message)) {
            echo "<p class='message'>" . htmlspecialchars($message) . "</p>";
        }
        ?>
        <form action="" method="post">
            <label for="action_type">Action Type:</label>
            <select id="action_type" name="action_type" onchange="toggleForm()" required>
                <option value="">--Select Action--</option>
                <option value="add">Add</option>
                <option value="update">Update</option>
            </select>

            <label for="entity_type">Entity Type:</label>
            <select id="entity_type" name="entity_type" onchange="toggleForm()" required>
                <option value="">--Select Type--</option>
                <option value="patient">Patient</option>
                <option value="doctor">Doctor</option>
            </select>

            <!-- Patient Form -->
            <div id="patient_form" class="hidden">
                <h3>Patient Information</h3>
                <div>
                    <label for="patient_id">Patient ID (only for update):</label>
                    <input type="number" id="patient_id" name="patient_id">
                </div>
                <label for="patient_name">Name:</label>
                <input type="text" id="patient_name" name="patient_name">
                <label for="patient_gender">Gender:</label>
                <input type="text" id="patient_gender" name="patient_gender">
                <label for="patient_ethnicity">Ethnicity:</label>
                <input type="text" id="patient_ethnicity" name="patient_ethnicity">

                <div id="login_fields">
                    <h3>Login Information (Only for Add):</h3>
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password">
                </div>
            </div>

            <!-- Doctor Form -->
            <div id="doctor_form" class="hidden">
                <h3>Doctor Information</h3>
                <div>
                    <label for="doctor_id">Doctor ID (only for update):</label>
                    <input type="number" id="doctor_id" name="doctor_id">
                </div>
                <label for="doctor_specialization">Specialized Disease:</label>
                <input type="text" id="doctor_specialization" name="doctor_specialization">

                <div id="login_fields">
                    <h3>Login Information (Only for Add):</h3>
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password">
                </div>
            </div>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>