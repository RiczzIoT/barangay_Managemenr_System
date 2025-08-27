<?php
include '../includes/connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data for blotter records
    $blotter_no = $conn->real_escape_string($_POST['blotter_no']);
    $filing_date = $conn->real_escape_string($_POST['filing_date']);
    $case_title = $conn->real_escape_string($_POST['case_title']);
    $case_nature = $conn->real_escape_string($_POST['case_nature']);
    $complainant_name = $conn->real_escape_string($_POST['complainant_name']);
    $complainant_address = $conn->real_escape_string($_POST['complainant_address']);
    $respondent_name = $conn->real_escape_string($_POST['respondent_name']);
    $respondent_address = $conn->real_escape_string($_POST['respondent_address']);
    $case_details = $conn->real_escape_string($_POST['case_details']);
    $incident_location = $conn->real_escape_string($_POST['incident_location']);
    $incident_time = $conn->real_escape_string($_POST['incident_time']);
    $filing_purpose = $conn->real_escape_string($_POST['filing_purpose']);

    // Insert into blotter_records table
    $sql = "INSERT INTO blotter_records (
                blotter_no, filing_date, case_title, case_nature, complainant_name, complainant_address, 
                respondent_name, respondent_address, case_details, incident_location, incident_time, 
                filing_purpose, created_at
            ) VALUES (
                '$blotter_no', '$filing_date', '$case_title', '$case_nature', '$complainant_name', '$complainant_address', 
                '$respondent_name', '$respondent_address', '$case_details', '$incident_location', '$incident_time', 
                '$filing_purpose', NOW()
            )";

    // Debugging output
    echo "SQL Query: " . htmlspecialchars($sql) . "<br>";

    if ($conn->query($sql) === TRUE) {
        $last_id = $conn->insert_id;
        $certificate_type = $_POST['certificate_type'] ?? ''; // Default value if not set
        switch($certificate_type) {
            case 'BARANGAY-BLOTTER':
                header("Location: blotter_pdf.php?id=$last_id");
                break;
            default:
                echo "Invalid certificate type: " . htmlspecialchars($certificate_type);
        }
    } else {
        echo "Error: " . htmlspecialchars($sql) . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
