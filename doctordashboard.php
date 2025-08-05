<?php
session_start();
include("dbconnect.php");

// Fetch the doctor’s details from the login and doctor table
$user_id = $_SESSION['login_id'];
$query_doctor_details = "SELECT l.username, d.specialized_disease 
                         FROM login l 
                         JOIN doctor d ON l.login_id = d.doctor_id 
                         WHERE l.login_id = ?";
$stmt_doctor_details = $conn->prepare($query_doctor_details);
$stmt_doctor_details->bind_param("i", $user_id);
$stmt_doctor_details->execute();
$result_doctor_details = $stmt_doctor_details->get_result();
$doctor = $result_doctor_details->fetch_assoc();
$doctor_name = $doctor['username'] ?? 'Doctor';
$specialized_disease = $doctor['specialized_disease'] ?? '';

// Fetch patients with diseases matching the doctor's specialization
$query_matching_patients = "SELECT DISTINCT p.Patient_ID, p.Name 
                             FROM patient p 
                             JOIN patient_disease pd ON p.Patient_ID = pd.Patient_ID 
                             JOIN disease d ON pd.disease_id = d.disease_id 
                             WHERE d.name = ?";
$stmt_matching_patients = $conn->prepare($query_matching_patients);
$stmt_matching_patients->bind_param("s", $specialized_disease);
$stmt_matching_patients->execute();
$result_matching_patients = $stmt_matching_patients->get_result();

// Capture selected patient ID and section
$selected_patient_id = $_POST['patient_id'] ?? '';
$selected_option = $_POST['section'] ?? 'Select';

// Fetch selected patient's name if a patient ID is selected
$patient_name = '';
if ($selected_patient_id) {
    $query_patient_name = "SELECT Name FROM patient WHERE Patient_ID = ?";
    $stmt_patient_name = $conn->prepare($query_patient_name);
    $stmt_patient_name->bind_param("i", $selected_patient_id);
    $stmt_patient_name->execute();
    $result_patient_name = $stmt_patient_name->get_result();
    $patient = $result_patient_name->fetch_assoc();
    $patient_name = $patient['Name'] ?? '';
}

// Handle Editing Drug Responses
if (isset($_POST['edit_drug_response'])) {
    $response_id = $_POST['response_id'];
    $new_dosage = $_POST['dosage'];
    $new_response_type = $_POST['response_type'];

    $update_query = "UPDATE drug_response 
                     SET Dosage = ?, Response_Type = ? 
                     WHERE Response_ID = ?";
    $stmt_update = $conn->prepare($update_query);
    $stmt_update->bind_param("isi", $new_dosage, $new_response_type, $response_id);
    $stmt_update->execute();
    echo "<script>alert('Drug Response updated successfully!');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #4CAF50;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center.
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .container {
            margin: 20px auto;
            width: 90%;
            max-width: 1200px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        label {
            font-weight: bold;
        }
        select, button, input[type="number"], input[type="text"] {
            padding: 10px;
            margin: 15px 0;
            width: 100%;
            max-width: 300px;
            border-radius: 5px;
            border: 1px solid #ddd.
        }
        table {
            width: 100%;
            border-collapse: collapse.
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left.
        }
        th {
            background-color: #f4f4f4.
        }
        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer.
        }
        button:hover {
            background-color: #45a049.
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Welcome, Dr. <?php echo htmlspecialchars($doctor_name); ?> - Specialized in <?php echo htmlspecialchars($specialized_disease); ?></h1>
    </div>

    <div class="container">
        <h2>Patients Matching Your Specialization</h2>
        <form method="POST">
            <label for="patient_id">Select Patient:</label>
            <select name="patient_id" id="patient_id" onchange="this.form.submit()">
                <option value="">Select Patient</option>
                <?php while ($patient = $result_matching_patients->fetch_assoc()) { ?>
                    <option value="<?php echo $patient['Patient_ID']; ?>" <?php if ($selected_patient_id == $patient['Patient_ID']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($patient['Name']); ?>
                    </option>
                <?php } ?>
            </select>
        </form>

        <?php if ($selected_patient_id) { ?>
            <form method="POST">
                <input type="hidden" name="patient_id" value="<?php echo htmlspecialchars($selected_patient_id); ?>">
                <label for="section">Select Information to Display:</label>
                <select name="section" id="section" onchange="this.form.submit()">
                    <option value="Select" <?php if ($selected_option == 'Select') echo 'selected'; ?>>Select</option>
                    <option value="PatientInfo" <?php if ($selected_option == 'PatientInfo') echo 'selected'; ?>>Patient Information</option>
                    <option value="Diseases" <?php if ($selected_option == 'Diseases') echo 'selected'; ?>>Diseases</option>
                    <option value="DrugResponses" <?php if ($selected_option == 'DrugResponses') echo 'selected'; ?>>Drug Responses</option>
                </select>
            </form>

            <?php
            if ($selected_option == 'PatientInfo') {
                $query_patient_info = "SELECT Patient_ID, Name, Gender, Ethnicity FROM patient WHERE Patient_ID = ?";
                $stmt_patient_info = $conn->prepare($query_patient_info);
                $stmt_patient_info->bind_param("i", $selected_patient_id);
                $stmt_patient_info->execute();
                $result_patient_info = $stmt_patient_info->get_result();
                $patient_info = $result_patient_info->fetch_assoc();
                if ($patient_info) {
                    ?>
                    <h2>Patient Information</h2>
                    <table>
                        <tr><th>Patient ID</th><td><?php echo htmlspecialchars($patient_info['Patient_ID']); ?></td></tr>
                        <tr><th>Name</th><td><?php echo htmlspecialchars($patient_info['Name']); ?></td></tr>
                        <tr><th>Gender</th><td><?php echo htmlspecialchars($patient_info['Gender']); ?></td></tr>
                        <tr><th>Ethnicity</th><td><?php echo htmlspecialchars($patient_info['Ethnicity']); ?></td></tr>
                    </table>
                    <?php
                }
            } elseif ($selected_option == 'Diseases') {
                $query_diseases = "SELECT d.name AS Disease_Name, pd.diagnosis_date 
                                   FROM patient_disease pd 
                                   JOIN disease d ON pd.disease_id = d.disease_id 
                                   WHERE pd.Patient_ID = ?";
                $stmt_diseases = $conn->prepare($query_diseases);
                $stmt_diseases->bind_param("i", $selected_patient_id);
                $stmt_diseases->execute();
                $result_diseases = $stmt_diseases->get_result();
                ?>
                <h2>Diseases</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Disease Name</th>
                            <th>Diagnosis Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($disease = $result_diseases->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($disease['Disease_Name']); ?></td>
                                <td><?php echo htmlspecialchars($disease['diagnosis_date']); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php
            } elseif ($selected_option == 'DrugResponses') {
                $query_drug_responses = "SELECT dr.Response_ID, d.name AS Drug_Name, dr.Response_Type, dr.Dosage, dr.Response_Date 
                                         FROM drug_response dr 
                                         JOIN drug d ON dr.Drug_ID = d.drug_id 
                                         WHERE dr.Patient_ID = ?";
                $stmt_drug_responses = $conn->prepare($query_drug_responses);
                $stmt_drug_responses->bind_param("i", $selected_patient_id);
                $stmt_drug_responses->execute();
                $result_drug_responses = $stmt_drug_responses->get_result();
                ?>
                <h2>Drug Responses</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Response ID</th>
                            <th>Drug Name</th>
                            <th>Response Type</th>
                            <th>Dosage</th>
                            <th>Response Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($response = $result_drug_responses->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($response['Response_ID']); ?></td>
                                <td><?php echo htmlspecialchars($response['Drug_Name']); ?></td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="response_id" value="<?php echo htmlspecialchars($response['Response_ID']); ?>">
                                        <input type="text" name="response_type" value="<?php echo htmlspecialchars($response['Response_Type']); ?>" required>
                                </td>
                                <td><input type="number" name="dosage" value="<?php echo htmlspecialchars($response['Dosage']); ?>" required></td>
                                <td><?php echo htmlspecialchars($response['Response_Date']); ?></td>
                                <td>
                                    <button type="submit" name="edit_drug_response">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php
            }
            ?>
        <?php } else { ?>
            <p>Please select a patient to view details.</p>
        <?php } ?>

        <a href="logout.php">Logout</a>
    </div>
</body>
</html>

<?php
$stmt_doctor_details->close();
$stmt_matching_patients->close();
if (isset($stmt_patient_name)) $stmt_patient_name->close();
if (isset($stmt_patient_info)) $stmt_patient_info->close();
if (isset($stmt_diseases)) $stmt_diseases->close();
if (isset($stmt_drug_responses)) $stmt_drug_responses->close();
$conn->close();
?>
