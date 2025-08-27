<?php
include '../includes/connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_number = $_POST['id_number'];
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $suffix = $_POST['suffix'];
    $sex = $_POST['sex'];
    $birthplace = $_POST['birthplace'];
    $birthdate = $_POST['birthdate'];
    $legal_age_date = isset($_POST['legal_age_date']) ? $_POST['legal_age_date'] : null; // Check if the field exists
    $residency_start_date = $_POST['residency_start_date'];
    $age = $_POST['age'];
    $requestor = $_POST['requestor'];
    $barangay = $_POST['barangay'];
    $issue_date = date('Y-m-d');
    $civil_status = $_POST['civil_status'];
    $contact_type = $_POST['contact_type'];
    $mothers_name = $_POST['mothers_name'];
    $fathers_name = $_POST['fathers_name'];
    $contact = $_POST['contact'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $citizenship = $_POST['citizenship'];
    $religion = $_POST['religion'];
    $occupation_status = $_POST['occupation_status'];
    $occupation = $_POST['occupation'];
    $business_name = $_POST['business_name'];
    $unit_room_floor = $_POST['unit_room_floor'];
    $building_name = $_POST['building_name'];
    $lot = $_POST['lot'];
    $block = $_POST['block'];
    $phase = $_POST['phase'];
    $house_number = $_POST['house_number'];
    $street = $_POST['street'];
    $subdivision = $_POST['subdivision'];
    $zone_no = $_POST['zone_no'];
    $address_type = $_POST['address_type'];
    $certificate_type = $_POST['certificate_type'];

    // Insert into certification table
    $sql = "INSERT INTO certification (
                id_number, first_name, middle_name, last_name, suffix, sex, birthplace, birthdate, legal_age_date,
                residency_start_date, age, requestor, barangay, issue_date, civil_status, contact_type, mothers_name, 
                fathers_name, contact, height, weight, citizenship, religion, occupation_status, occupation, 
                business_name, unit_room_floor, building_name, lot, block, phase, house_number, street, 
                subdivision, zone_no, address_type, certificate_type, created_at
            ) VALUES (
                '$id_number', '$first_name', '$middle_name', '$last_name', '$suffix', '$sex', '$birthplace', 
                '$birthdate', '$legal_age_date', '$residency_start_date', '$age', '$requestor', '$barangay',
                '$issue_date', '$civil_status', '$contact_type', '$mothers_name', '$fathers_name', '$contact',
                '$height', '$weight', '$citizenship', '$religion', '$occupation_status', '$occupation',
                '$business_name', '$unit_room_floor', '$building_name', '$lot', '$block', '$phase','$house_number',
                '$street', '$subdivision', '$zone_no', '$address_type', '$certificate_type', NOW()
            )";

    if ($conn->query($sql) === TRUE) {
        $last_id = $conn->insert_id;
        switch($certificate_type) {
            case 'BARANGAY-RESIDENCY':
                header("Location: residency_generate_pdf.php?id=$last_id");
                break;
            case 'CERTIFICATE-OF-INDIGENCY':
                header("Location: indigency_generate_pdf.php?id=$last_id");
                break;
            case 'BARANGAY-PERMIT':
                header("Location: permit_generate_pdf.php?id=$last_id");
                break;
            case 'BARANGAY-CLEARANCE':
                header("Location: clearance_generate_pdf.php?id=$last_id");
                break;
            case 'BARANGAY-CERTIFICATE-NO-PSA':
                header("Location: no_psa_generate_pdf.php?id=$last_id");
                break;
            case 'BARANGAY-BLOTTER':
                header("Location: blotter_pdf.php?id=$last_id");
                break;
            default:
                echo "Invalid certificate type.";
        }
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
