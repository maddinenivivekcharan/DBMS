<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

// Database configuration
$servername = "localhost";
$username = "root";
$password = "vsl123"; // Replace with your MySQL password
$dbname = "pharmogene"; // Replace with your database name

// Get the disease_id from the request (e.g., via GET or POST)
$disease_id = isset($_GET['disease_id']) ? intval($_GET['disease_id']) : 0;

// Validate disease_id
if ($disease_id <= 0) {
    die(json_encode(["error" => "Invalid disease_id provided."]));
}

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["error" => $conn->connect_error]));
}

// SQL query to fetch the required data based on disease_id
$sql = "
    SELECT 
        d.disease_id,
        d.name AS disease_name,
        pd.Patient_ID,
        ps.SNP_ID,
        snp.Reference_Allele,
        snp.Alternate_Allele,
        dr.Drug_ID,
        dr.Response_Type AS drug_response
    FROM 
        disease d
    JOIN 
        patient_disease pd ON d.disease_id = pd.disease_id
    JOIN 
        patient_snp ps ON pd.Patient_ID = ps.Patient_ID
    JOIN 
        snp snp ON ps.SNP_ID = snp.SNP_ID
    JOIN 
        drug_response dr ON pd.Patient_ID = dr.Patient_ID
    WHERE 
        d.disease_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $disease_id);
$stmt->execute();

$result = $stmt->get_result();

$data = [];
if ($result->num_rows > 0) {
    // Fetch all rows as an associative array
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

// File path for the JSON file
$jsonFile = __DIR__ . "/filtered_data.json"; // This saves the JSON file in the same directory as this script

// Save the data to the JSON file
file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT));

// Return the JSON data as the API response
echo json_encode($data);

$stmt->close();
$conn->close();
?>
