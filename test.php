<?php
include 'dbconnect.php';

// Fetch patient lab tests
$patient_id = null;
$lab_tests = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['fetch_tests'])) {
    $patient_id = $_POST['Patient_ID'];
    $sql = "SELECT * FROM lab_test WHERE Patient_ID = '$patient_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $lab_tests[] = $row;
        }
    } else {
        echo "<p>No lab tests found for Patient ID $patient_id.</p>";
    }
}

// Add or update lab test
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_update_test'])) {
    $test_id = $_POST['Test_ID'];
    $patient_id = $_POST['Patient_ID'];
    $test_name = $_POST['Test_Name'];
    $result = $_POST['Result'];
    $test_date = $_POST['Test_Date'];

    if ($test_id) {
        // Update existing test
        $sql = "UPDATE lab_test SET Test_Name = '$test_name', Result = '$result', Test_Date = '$test_date' WHERE Test_ID = '$test_id' AND Patient_ID = '$patient_id'";
        if ($conn->query($sql) === TRUE) {
            echo "<p>Lab test updated successfully!</p>";
        } else {
            echo "<p>Error updating lab test: " . $conn->error . "</p>";
        }
    } else {
        // Add new test
        $sql = "INSERT INTO lab_test (Patient_ID, Test_Name, Result, Test_Date) VALUES ('$patient_id', '$test_name', '$result', '$test_date')";
        if ($conn->query($sql) === TRUE) {
            echo "<p>New lab test added successfully!</p>";
        } else {
            echo "<p>Error adding lab test: " . $conn->error . "</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Test Management</title>
    <link rel="stylesheet" href="test.css">
</head>
<body>
    <div class="container">
        <h1>Lab Test Management</h1>

        <!-- Search Lab Tests -->
        <h2>Search Lab Tests by Patient ID</h2>
        <form method="post" action="#lab-tests">
            <label for="Patient_ID">Patient ID:</label>
            <input type="number" id="Patient_ID" name="Patient_ID" required>
            <button type="submit" name="fetch_tests">Search Lab Tests</button>
        </form>

        <!-- Display Lab Tests -->
        <?php if ($patient_id): ?>
            <h2 id="lab-tests">Lab Tests for Patient ID: <?php echo $patient_id; ?></h2>
            <table>
                <tr>
                    <th>Test ID</th>
                    <th>Test Name</th>
                    <th>Result</th>
                    <th>Test Date</th>
                </tr>
                <?php foreach ($lab_tests as $test): ?>
                    <tr>
                        <td><?php echo $test['Test_ID']; ?></td>
                        <td><?php echo $test['Test_Name']; ?></td>
                        <td><?php echo $test['Result']; ?></td>
                        <td><?php echo $test['Test_Date']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php elseif (isset($patient_id)): ?>
            <p>No lab tests found for Patient ID: <?php echo $patient_id; ?></p>
        <?php endif; ?>

        <!-- Add or Update Lab Test -->
        <h2>Add or Update Lab Test</h2>
        <form method="post">
            <input type="hidden" name="Test_ID" id="Test_ID" value="">
            
            <label for="Patient_ID">Patient ID:</label>
            <input type="number" id="Patient_ID" name="Patient_ID" value="<?php echo isset($patient_id) ? $patient_id : ''; ?>" required readonly>
            
            <label for="Test_Name">Test Name:</label>
            <input type="text" id="Test_Name" name="Test_Name" required>
            
            <label for="Result">Result:</label>
            <input type="text" id="Result" name="Result" required>
            
            <label for="Test_Date">Test Date:</label>
            <input type="datetime-local" id="Test_Date" name="Test_Date" required>
            
            <button type="submit" name="add_update_test">Add/Update Lab Test</button>
        </form>
    </div>
</body>
</html>

