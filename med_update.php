<?php
include 'dbconnect.php';

// Fetch medical history for a patient
$patient_id = null;
$medical_history = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['fetch_history'])) {
    $patient_id = intval($_POST['Patient_ID']);
    $sql = "SELECT * FROM medical_history WHERE Patient_ID = '$patient_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $medical_history[] = $row;
        }
    } else {
        echo "<p>No medical history found for Patient ID $patient_id.</p>";
    }
}

// Add or update medical history
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_update_history'])) {
    $medical_history_id = $_POST['Medical_History_ID'] ?? null; // If using auto-increment ID
    $patient_id = intval($_POST['Patient_ID']);
    $condition = $_POST['Condition_'];
    $allergies = $_POST['Allergies'];
    $treatments = $_POST['Treatments'];

    if ($medical_history_id) {
        // Update existing medical history
        $sql = "UPDATE medical_history 
                SET Condition_ = '$condition', Allergies = '$allergies', Treatments = '$treatments' 
                WHERE Medical_History_ID = '$medical_history_id' AND Patient_ID = '$patient_id'";
        if ($conn->query($sql) === TRUE) {
            echo "<p>Medical history updated successfully!</p>";
        } else {
            echo "<p>Error updating medical history: " . $conn->error . "</p>";
        }
    } else {
        // Add new medical history
        $sql = "INSERT INTO medical_history (Patient_ID, Condition_, Allergies, Treatments) 
                VALUES ('$patient_id', '$condition', '$allergies', '$treatments')";
        if ($conn->query($sql) === TRUE) {
            echo "<p>New medical history added successfully!</p>";
        } else {
            echo "<p>Error adding medical history: " . $conn->error . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical History Management</title>
    <link rel="stylesheet" href="test.css">
</head>
<body>
    <div class="container">
        <h1>Medical History Management</h1>

        <!-- Search Medical History -->
        <h2>Search Medical History by Patient ID</h2>
        <form method="post" action="#medical-history">
            <label for="Patient_ID">Patient ID:</label>
            <input type="number" id="Patient_ID" name="Patient_ID" required>
            <button type="submit" name="fetch_history">Search Medical History</button>
        </form>

        <!-- Display Medical History -->
        <?php if ($patient_id): ?>
            <h2 id="medical-history">Medical History for Patient ID: <?php echo $patient_id; ?></h2>
            <table>
                <tr>
                    <th>Medical History ID</th>
                    <th>Condition</th>
                    <th>Allergies</th>
                    <th>Treatments</th>
                </tr>
                <?php foreach ($medical_history as $history): ?>
                    <tr>
                        <td><?php echo $history['Medical_History_ID']; ?></td>
                        <td><?php echo $history['Condition_']; ?></td>
                        <td><?php echo $history['Allergies']; ?></td>
                        <td><?php echo $history['Treatments']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php elseif (isset($patient_id)): ?>
            <p>No medical history found for Patient ID: <?php echo $patient_id; ?></p>
        <?php endif; ?>

        <!-- Add or Update Medical History -->
        <h2>Add or Update Medical History</h2>
        <form method="post">
            <input type="hidden" name="Medical_History_ID" id="Medical_History_ID" value="">
            
            <label for="Patient_ID">Patient ID:</label>
            <input type="number" id="Patient_ID" name="Patient_ID" value="<?php echo isset($patient_id) ? $patient_id : ''; ?>" required readonly>
            
            <label for="Condition_">Condition:</label>
            <input type="text" id="Condition_" name="Condition_" required>
            
            <label for="Allergies">Allergies:</label>
            <textarea id="Allergies" name="Allergies" required></textarea>
            
            <label for="Treatments">Treatments:</label>
            <textarea id="Treatments" name="Treatments" required></textarea>
            
            <button type="submit" name="add_update_history">Add/Update Medical History</button>
        </form>
    </div>
</body>
</html>
