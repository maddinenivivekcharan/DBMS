<?php
session_start();
include("dbconnect.php");

$user_id = $_SESSION['login_id'];

// Initialize the selected option with a default value
$selected_option = $_POST['section'] ?? 'Select';

// Fetch patient information
$query_patient = "SELECT name, gender, ethnicity FROM patient WHERE Patient_ID = ?";
$stmt_patient = $conn->prepare($query_patient);
$stmt_patient->bind_param("i", $user_id);
$stmt_patient->execute();
$result_patient = $stmt_patient->get_result();
$patient = $result_patient->fetch_assoc();

// Handle the "Download Medical History as CSV" request
if (isset($_GET['download_csv'])) {
    $query_history = "SELECT Condition_, Allergies, Treatments FROM medical_history WHERE Patient_ID = ?";
    $stmt_history = $conn->prepare($query_history);
    $stmt_history->bind_param("i", $user_id);
    $stmt_history->execute();
    $result_history = $stmt_history->get_result();

    // Set headers for the CSV file download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=Medical_History.csv');

    // Open output stream for writing
    $output = fopen('php://output', 'w');

    // Write column headers
    fputcsv($output, ['Condition', 'Allergies', 'Treatments']);

    // Write rows
    while ($row = $result_history->fetch_assoc()) {
        fputcsv($output, [
            $row['Condition_'] ?? 'N/A',
            $row['Allergies'] ?? 'N/A',
            $row['Treatments'] ?? 'N/A',
        ]);
    }

    fclose($output);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #4CAF50;
            padding: 15px;
            border-radius: 10px;
            color: white;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($patient['name'] ?? 'Unknown'); ?></h1>
    </div>

    <div class="container">
        <h2>Patient Information</h2>
        <p>Gender: <?php echo htmlspecialchars($patient['gender'] ?? 'N/A'); ?></p>
        <p>Ethnicity: <?php echo htmlspecialchars($patient['ethnicity'] ?? 'N/A'); ?></p>

        <form method="POST">
            <label for="section">Select Information to Display:</label>
            <select name="section" id="section" onchange="this.form.submit()">
                <option value="Select" <?php if ($selected_option == 'Select') echo 'selected'; ?>>Select</option>
                <option value="Diseases" <?php if ($selected_option == 'Diseases') echo 'selected'; ?>>Diseases</option>
                <option value="Prescriptions" <?php if ($selected_option == 'Prescriptions') echo 'selected'; ?>>Prescriptions</option>
                <option value="LabTests" <?php if ($selected_option == 'LabTests') echo 'selected'; ?>>Lab Tests</option>
                <option value="DrugResponses" <?php if ($selected_option == 'DrugResponses') echo 'selected'; ?>>Drug Responses</option>
                <option value="MedicalHistory" <?php if ($selected_option == 'MedicalHistory') echo 'selected'; ?>>Medical History</option>
            </select>
        </form>

        <?php
        if ($selected_option == 'Diseases') {
            $query_diseases = "SELECT d.name, pd.diagnosis_date 
                               FROM disease d 
                               JOIN patient_disease pd ON d.disease_id = pd.disease_id 
                               WHERE pd.Patient_ID = ?";
            $stmt_diseases = $conn->prepare($query_diseases);
            $stmt_diseases->bind_param("i", $user_id);
            $stmt_diseases->execute();
            $result_diseases = $stmt_diseases->get_result();
            ?>
            <h2>Your Diseases</h2>
            <ul>
                <?php while ($disease = $result_diseases->fetch_assoc()) { ?>
                    <li><?php echo htmlspecialchars($disease['name'] ?? 'Unknown'); ?> - Diagnosed on: <?php echo htmlspecialchars($disease['diagnosis_date'] == '0000-00-00' ? 'N/A' : $disease['diagnosis_date']); ?></li>
                <?php } ?>
            </ul>
            <?php
        } elseif ($selected_option == 'Prescriptions') {
            $query_prescriptions = "SELECT dr.name AS drug_name, dd.drug_id 
                                    FROM disease_drug dd 
                                    JOIN drug dr ON dd.drug_id = dr.drug_id 
                                    JOIN patient_disease pd ON dd.disease_id = pd.disease_id 
                                    WHERE pd.Patient_ID = ?";
            $stmt_prescriptions = $conn->prepare($query_prescriptions);
            $stmt_prescriptions->bind_param("i", $user_id);
            $stmt_prescriptions->execute();
            $result_prescriptions = $stmt_prescriptions->get_result();
            ?>
            <h2>Your Prescriptions</h2>
            <table>
                <thead>
                    <tr>
                        <th>Drug Name</th>
                        <th>Drug ID</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($prescription = $result_prescriptions->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($prescription['drug_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($prescription['drug_id'] ?? 'N/A'); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <?php
        } elseif ($selected_option == 'LabTests') {
            $query_lab_tests = "SELECT test_name, test_date, result FROM lab_test WHERE Patient_ID = ?";
            $stmt_lab_tests = $conn->prepare($query_lab_tests);
            $stmt_lab_tests->bind_param("i", $user_id);
            $stmt_lab_tests->execute();
            $result_lab_tests = $stmt_lab_tests->get_result();
            ?>
            <h2>Your Lab Tests</h2>
            <table>
                <thead>
                    <tr>
                        <th>Test Name</th>
                        <th>Test Date</th>
                        <th>Result</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($lab_test = $result_lab_tests->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($lab_test['test_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($lab_test['test_date'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($lab_test['result'] ?? 'N/A'); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <?php
        } elseif ($selected_option == 'DrugResponses') {
            $query_drug_responses = "SELECT dr.Response_ID, dr.Response_Type, dr.Dosage, dr.Response_Date, 
                                            d.name AS disease_name, drg.name AS drug_name, dr.Drug_ID
                                     FROM drug_response dr 
                                     LEFT JOIN disease d ON dr.disease_id = d.disease_id 
                                     LEFT JOIN drug drg ON dr.Drug_ID = drg.drug_id 
                                     WHERE dr.Patient_ID = ?";
            $stmt_drug_responses = $conn->prepare($query_drug_responses);
            $stmt_drug_responses->bind_param("i", $user_id);
            $stmt_drug_responses->execute();
            $result_drug_responses = $stmt_drug_responses->get_result();
            ?>
            <h2>Your Drug Responses</h2>
            <table>
                <thead>
                    <tr>
                        <th>Drug Name</th>
                        <th>Response Type</th>
                        <th>Dosage</th>
                        <th>Response Date</th>
                        <th>Disease</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($drug_response = $result_drug_responses->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($drug_response['drug_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($drug_response['Response_Type'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($drug_response['Dosage'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($drug_response['Response_Date'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($drug_response['disease_name'] ?? 'N/A'); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <?php
        } elseif ($selected_option == 'MedicalHistory') {
            $query_history = "SELECT Condition_, Allergies, Treatments FROM medical_history WHERE Patient_ID = ?";
            $stmt_history = $conn->prepare($query_history);
            $stmt_history->bind_param("i", $user_id);
            $stmt_history->execute();
            $result_history = $stmt_history->get_result();
            ?>
            <h2>Your Medical History</h2>
            <table>
                <thead>
                    <tr>
                        <th>Condition</th>
                        <th>Allergies</th>
                        <th>Treatments</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($history = $result_history->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($history['Condition_'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($history['Allergies'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($history['Treatments'] ?? 'N/A'); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <form method="GET">
                <button type="submit" name="download_csv">Download Medical History as CSV</button>
            </form>
            <?php
        }
        ?>
         <a href="logout.php">Logout</a>
    </div>
</body>
</html>

<?php
// Close all prepared statements and the database connection
$stmt_patient->close();
if (isset($stmt_diseases)) $stmt_diseases->close();
if (isset($stmt_prescriptions)) $stmt_prescriptions->close();
if (isset($stmt_lab_tests)) $stmt_lab_tests->close();
if (isset($stmt_drug_responses)) $stmt_drug_responses->close();
if (isset($stmt_history)) $stmt_history->close();
$conn->close();
?>             
