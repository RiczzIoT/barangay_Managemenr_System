<?php
include '../includes/connect.php'; // Make sure you have this file with the database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data
    $blotter_no = mysqli_real_escape_string($conn, $_POST['blotter_no']);
    $filing_date = mysqli_real_escape_string($conn, $_POST['filing_date']);
    $case_title = mysqli_real_escape_string($conn, $_POST['case_title']);
    $case_nature = mysqli_real_escape_string($conn, $_POST['case_nature']);
    $complainant_name = mysqli_real_escape_string($conn, $_POST['complainant_name']);
    $complainant_address = mysqli_real_escape_string($conn, $_POST['complainant_address']);
    $respondent_name = mysqli_real_escape_string($conn, $_POST['respondent_name']);
    $respondent_address = mysqli_real_escape_string($conn, $_POST['respondent_address']);
    $case_details = mysqli_real_escape_string($conn, $_POST['case_details']);
    $incident_location = mysqli_real_escape_string($conn, $_POST['incident_location']);
    $incident_time = mysqli_real_escape_string($conn, $_POST['incident_time']);
    $filing_purpose = mysqli_real_escape_string($conn, $_POST['filing_purpose']);

    // Insert the data into the blotter_records table
    $sql = "INSERT INTO blotter_records (blotter_no, filing_date, case_title, case_nature, complainant_name, complainant_address, respondent_name, respondent_address, case_details, incident_location, incident_time, filing_purpose) 
            VALUES ('$blotter_no', '$filing_date', '$case_title', '$case_nature', '$complainant_name', '$complainant_address', '$respondent_name', '$respondent_address', '$case_details', '$incident_location', '$incident_time', '$filing_purpose')";

    if (mysqli_query($conn, $sql)) {
        // Redirect to success page or show success message
        echo "Blotter submitted successfully!";
        // You can redirect to a success page or somewhere else:
        // header('Location: success_page.php');
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
} else {
    echo "Invalid request method.";
}
?>
