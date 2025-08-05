<?php
include 'dbconnect.php';

// Fetch patient drug responses
$patient_id = null;
$drug_responses = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['fetch_responses'])) {
    $patient_id = $_POST['Patient_ID'];
    $sql = "SELECT * FROM drug_response WHERE patient_id = '$patient_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $drug_responses[] = $row;
        }
    } else {
        echo "<p>No drug responses found for Patient ID $patient_id.</p>";
    }
}

// Add or update drug response
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_update_response'])) {
    $response_id = $_POST['Response_ID'] ?? null;
    $patient_id = $_POST['Patient_ID'];
    $drug_id = $_POST['Drug_ID'];
    $response_type = $_POST['Response_Type'];
    $dosage = $_POST['Dosage'];
    $response_date = $_POST['Response_Date'];
    $disease_id = $_POST['Disease_ID'];

    if ($response_id) {
        // Update existing response
        $sql = "UPDATE drug_response 
                SET drug_id = '$drug_id', response_type = '$response_type', dosage = '$dosage', 
                    response_date = '$response_date', disease_id = '$disease_id' 
                WHERE response_id = '$response_id' AND patient_id = '$patient_id'";
        if ($conn->query($sql) === TRUE) {
            echo "<p>Drug response updated successfully!</p>";
        } else {
            echo "<p>Error updating drug response: " . $conn->error . "</p>";
        }
    } else {
        // Add new response
        $sql = "INSERT INTO drug_response (patient_id, drug_id, response_type, dosage, response_date, disease_id) 
                VALUES ('$patient_id', '$drug_id', '$response_type', '$dosage', '$response_date', '$disease_id')";
        if ($conn->query($sql) === TRUE) {
            echo "<p>New drug response added successfully!</p>";
        } else {
            echo "<p>Error adding drug response: " . $conn->error . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drug Response Management</title>
    <link rel="stylesheet" href="test.css">
</head>
<body>
    <div class="container">
        <h1>Drug Response Management</h1>

        <!-- Search Drug Responses -->
        <h2>Search Drug Responses by Patient ID</h2>
        <form method="post" action="#drug-responses">
            <label for="Patient_ID">Patient ID:</label>
            <input type="number" id="Patient_ID" name="Patient_ID" required>
            <button type="submit" name="fetch_responses">Search Drug Responses</button>
        </form>

        <!-- Display Drug Responses -->
        <?php if ($patient_id): ?>
            <h2 id="drug-responses">Drug Responses for Patient ID: <?php echo $patient_id; ?></h2>
            <table>
                <tr>
                    <th>Response ID</th>
                    <th>Drug ID</th>
                    <th>Response Type</th>
                    <th>Dosage</th>
                    <th>Response Date</th>
                    <th>Disease ID</th>
                </tr>
                <?php foreach ($drug_responses as $response): ?>
                    <tr>
                        <td><?php echo $response['response_id']; ?></td>
                        <td><?php echo $response['drug_id']; ?></td>
                        <td><?php echo $response['response_type']; ?></td>
                        <td><?php echo $response['dosage']; ?></td>
                        <td><?php echo $response['response_date']; ?></td>
                        <td><?php echo $response['disease_id']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php elseif (isset($patient_id)): ?>
            <p>No drug responses found for Patient ID: <?php echo $patient_id; ?></p>
        <?php endif; ?>

        <!-- Add or Update Drug Response -->
        <h2>Add or Update Drug Response</h2>
        <form method="post">
            <input type="hidden" name="Response_ID" id="Response_ID" value="">
            
            <label for="Patient_ID">Patient ID:</label>
            <input type="number" id="Patient_ID" name="Patient_ID" value="<?php echo isset($patient_id) ? $patient_id : ''; ?>" required readonly>
            
            <label for="Drug_ID">Drug ID:</label>
            <input type="text" id="Drug_ID" name="Drug_ID" required>
            
            <label for="Response_Type">Response Type:</label>
            <input type="text" id="Response_Type" name="Response_Type" required>
            
            <label for="Dosage">Dosage:</label>
            <input type="number" id="Dosage" name="Dosage" required>
            
            <label for="Response_Date">Response Date:</label>
            <input type="date" id="Response_Date" name="Response_Date" required>
            
            <label for="Disease_ID">Disease ID:</label>
            <input type="text" id="Disease_ID" name="Disease_ID" required>
            
            <button type="submit" name="add_update_response">Add/Update Drug Response</button>
        </form>
    </div>
</body>
</html>
