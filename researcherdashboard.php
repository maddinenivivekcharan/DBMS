<?php
session_start();
include("dbconnect.php");

// Verify if the user is logged in
if (!isset($_SESSION['login_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['login_id'];

// Fetch the researcher's username from the login table
$query_username = "SELECT username FROM login WHERE login_id = ?";
$stmt_username = $conn->prepare($query_username);
$stmt_username->bind_param("i", $user_id);
$stmt_username->execute();
$result_username = $stmt_username->get_result();
$user = $result_username->fetch_assoc();
$username = $user['username'];

// Capture selected options
$selected_chromosome = $_POST['chromosome'] ?? '';
$selected_patient = $_POST['patient_id'] ?? '';
$selected_option = $_POST['section'] ?? '';

// Fetch distinct chromosomes for dropdown
$query_chromosomes = "SELECT DISTINCT Chromosome FROM snp";
$result_chromosomes = $conn->query($query_chromosomes);

// Fetch patients for dropdown
$query_patients = "SELECT Patient_ID, Name FROM patient";
$result_patients = $conn->query($query_patients);

// Fetch SNPs based on selected chromosome
$snps = [];
if ($selected_chromosome) {
    $query_snps = "SELECT SNP_ID, Gene_ID, Chromosome, Position, Alternate_Allele, Reference_Allele, Effect 
                   FROM snp 
                   WHERE Chromosome = ?";
    $stmt_snps = $conn->prepare($query_snps);
    $stmt_snps->bind_param("s", $selected_chromosome);
    $stmt_snps->execute();
    $result_snps = $stmt_snps->get_result();
    while ($row = $result_snps->fetch_assoc()) {
        $snps[] = $row;
    }
}

// Fetch patient details based on selected options
$patient_details = [];
if ($selected_patient && $selected_option == 'AlleleDetails') {
    $query_alleles = "SELECT ps.Patient_SNP_ID, ps.Allele, dr.name AS Drug_Name, drg.Response_Type, drg.Dosage
                      FROM patient_snp ps
                      JOIN snp s ON ps.SNP_ID = s.SNP_ID
                      JOIN drug_response drg ON ps.Patient_ID = drg.Patient_ID
                      JOIN drug dr ON drg.Drug_ID = dr.drug_id
                      WHERE ps.Patient_ID = ?";
    $stmt_alleles = $conn->prepare($query_alleles);
    $stmt_alleles->bind_param("i", $selected_patient);
    $stmt_alleles->execute();
    $patient_details['allele_details'] = $stmt_alleles->get_result();
}

// Fetch Drug Response Summary for the selected patient
$response_data_patient = [];
$total_responses_patient = 0;
if ($selected_patient && $selected_option == 'DrugResponseSummary') {
    $query_response_summary_patient = "SELECT Response_Type, COUNT(*) as count 
                                        FROM drug_response 
                                        WHERE Patient_ID = ? 
                                        GROUP BY Response_Type";
    $stmt_response_summary_patient = $conn->prepare($query_response_summary_patient);
    $stmt_response_summary_patient->bind_param("i", $selected_patient);
    $stmt_response_summary_patient->execute();
    $result_response_summary_patient = $stmt_response_summary_patient->get_result();

    while ($row = $result_response_summary_patient->fetch_assoc()) {
        $response_data_patient[] = $row;
        $total_responses_patient += $row['count'];
    }
}

// Fetch Drug Response Summary for All Patients
$response_data_all = [];
$total_responses_all = 0;
$query_response_summary_all = "SELECT Response_Type, COUNT(*) as count FROM drug_response GROUP BY Response_Type";
$result_response_summary_all = $conn->query($query_response_summary_all);

while ($row = $result_response_summary_all->fetch_assoc()) {
    $response_data_all[] = $row;
    $total_responses_all += $row['count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Researcher Dashboard - Comprehensive View</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            padding: 15px;
            text-align: center;
            font-size: 24px;
        }
        .container {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        select, button {
            padding: 10px;
            margin: 15px 0;
            width: 100%;
            max-width: 300px;
            border-radius: 5px;
            border: 1px solid #ddd;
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
        canvas {
            margin-top: 20px;
            max-width: 400px;
            max-height: 400px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="header">Welcome, <?php echo htmlspecialchars($username); ?> - Researcher Dashboard</div>

    <div class="container">
        <h2>Filter SNPs by Chromosome</h2>
        <form method="POST">
            <label for="chromosome">Select Chromosome:</label>
            <select name="chromosome" id="chromosome" onchange="this.form.submit()">
                <option value="">Select Chromosome</option>
                <?php while ($chromosome = $result_chromosomes->fetch_assoc()) { ?>
                    <option value="<?php echo $chromosome['Chromosome']; ?>" <?php if ($selected_chromosome == $chromosome['Chromosome']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($chromosome['Chromosome']); ?>
                    </option>
                <?php } ?>
            </select>
        </form>

        <?php if ($selected_chromosome) { ?>
            <h3>SNPs in Chromosome <?php echo htmlspecialchars($selected_chromosome); ?></h3>
            <table>
                <thead>
                    <tr>
                        <th>SNP ID</th>
                        <th>Gene ID</th>
                        <th>Position</th>
                        <th>Alternate Allele</th>
                        <th>Reference Allele</th>
                        <th>Effect</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($snps as $snp) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($snp['SNP_ID']); ?></td>
                            <td><?php echo htmlspecialchars($snp['Gene_ID']); ?></td>
                            <td><?php echo htmlspecialchars($snp['Position']); ?></td>
                            <td><?php echo htmlspecialchars($snp['Alternate_Allele']); ?></td>
                            <td><?php echo htmlspecialchars($snp['Reference_Allele']); ?></td>
                            <td><?php echo htmlspecialchars($snp['Effect']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>

        <h2>Drug Response Summary (All Patients)</h2>
        <table>
            <thead>
                <tr>
                    <th>Response Type</th>
                    <th>Count</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($response_data_all as $response) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($response['Response_Type']); ?></td>
                        <td><?php echo $response['count']; ?></td>
                        <td><?php echo round(($response['count'] / $total_responses_all) * 100, 2); ?>%</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <canvas id="responseChartAll"></canvas>

        <h2>Patient Details</h2>
        <form method="POST">
            <label for="patient_id">Select Patient:</label>
            <select name="patient_id" id="patient_id" onchange="this.form.submit()">
                <option value="">Select Patient</option>
                <?php while ($patient = $result_patients->fetch_assoc()) { ?>
                    <option value="<?php echo $patient['Patient_ID']; ?>" <?php if ($selected_patient == $patient['Patient_ID']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($patient['Name']); ?>
                    </option>
                <?php } ?>
            </select>
        </form>

       
        <?php if ($selected_patient) { ?>
            <form method="POST">
                <input type="hidden" name="patient_id" value="<?php echo htmlspecialchars($selected_patient); ?>">
                <label for="section">Select Information to Display:</label>
                <select name="section" id="section" onchange="this.form.submit()">
                    <option value="">Select Section</option>
                    <option value="AlleleDetails" <?php if ($selected_option == 'AlleleDetails') echo 'selected'; ?>>Alternate and Reference Alleles with Drugs</option>
                    <option value="DrugResponseSummary" <?php if ($selected_option == 'DrugResponseSummary') echo 'selected'; ?>>Drug Response Summary (Selected Patient)</option>
                </select>
            </form>

            <?php if ($selected_option == 'AlleleDetails' && isset($patient_details['allele_details'])) { ?>
                <h3>Alternate and Reference Alleles with Drugs</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Patient SNP ID</th>
                            <th>Allele</th>
                            <th>Drug Name</th>
                            <th>Response Type</th>
                            <th>Dosage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($allele = $patient_details['allele_details']->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($allele['Patient_SNP_ID']); ?></td>
                                <td><?php echo htmlspecialchars($allele['Allele']); ?></td>
                                <td><?php echo htmlspecialchars($allele['Drug_Name']); ?></td>
                                <td><?php echo htmlspecialchars($allele['Response_Type']); ?></td>
                                <td><?php echo htmlspecialchars($allele['Dosage']); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>

            <?php if ($selected_option == 'DrugResponseSummary' && !empty($response_data_patient)) { ?>
                <h3>Drug Response Summary for Selected Patient</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Response Type</th>
                            <th>Count</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($response_data_patient as $response) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($response['Response_Type']); ?></td>
                                <td><?php echo $response['count']; ?></td>
                                <td><?php echo round(($response['count'] / $total_responses_patient) * 100, 2); ?>%</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <canvas id="responseChartPatient"></canvas>
            <?php } ?>
        <?php } ?>
    </div>

    <script>
        // Chart for All Patients' Drug Response Summary
        const responseChartAll = document.getElementById('responseChartAll').getContext('2d');
        const chartDataAll = {
            labels: <?php echo json_encode(array_column($response_data_all, 'Response_Type')); ?>,
            datasets: [{
                label: 'Drug Response Distribution (All Patients)',
                data: <?php echo json_encode(array_column($response_data_all, 'count')); ?>,
                backgroundColor: ['#4CAF50', '#FFA500', '#FF4500', '#87CEEB'],
                borderWidth: 1
            }]
        };

        new Chart(responseChartAll, {
            type: 'pie',
            data: chartDataAll,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });

        // Chart for Selected Patient's Drug Response Summary
        <?php if (!empty($response_data_patient)) { ?>
            const responseChartPatient = document.getElementById('responseChartPatient').getContext('2d');
            const chartDataPatient = {
                labels: <?php echo json_encode(array_column($response_data_patient, 'Response_Type')); ?>,
                datasets: [{
                    label: 'Drug Response Distribution (Selected Patient)',
                    data: <?php echo json_encode(array_column($response_data_patient, 'count')); ?>,
                    backgroundColor: ['#4CAF50', '#FFA500', '#FF4500', '#87CEEB'],
                    borderWidth: 1
                }]
            };

            new Chart(responseChartPatient, {
                type: 'pie',
                data: chartDataPatient,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    }
                }
            });
        <?php } ?>
    </script>
</body>
</html>

<?php
// Close all prepared statements and database connections
$stmt_username->close();
if (isset($stmt_snps)) $stmt_snps->close();
if (isset($stmt_alleles)) $stmt_alleles->close();
if (isset($stmt_response_summary_patient)) $stmt_response_summary_patient->close();
$conn->close();
?>
