<?php
// Include database connection
include '../includes/connect.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize input
    $id = $_POST['id'];
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $middle_name = mysqli_real_escape_string($conn, $_POST['middle_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $suffix = mysqli_real_escape_string($conn, $_POST['suffix']);
    $sex = mysqli_real_escape_string($conn, $_POST['sex']);
    $birthplace = mysqli_real_escape_string($conn, $_POST['birthplace']);
    $birthdate = $_POST['birthdate'];
    $age = $_POST['age'];
    $civil_status = mysqli_real_escape_string($conn, $_POST['civil_status']);
    $contact_type = mysqli_real_escape_string($conn, $_POST['contact_type']);
    $mothers_name = mysqli_real_escape_string($conn, $_POST['mothers_name']);
    $fathers_name = mysqli_real_escape_string($conn, $_POST['fathers_name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $height = mysqli_real_escape_string($conn, $_POST['height']);
    $barangay = mysqli_real_escape_string($conn, $_POST['barangay']);
    $weight = mysqli_real_escape_string($conn, $_POST['weight']);
    $citizenship = mysqli_real_escape_string($conn, $_POST['citizenship']);
    $religion = mysqli_real_escape_string($conn, $_POST['religion']);
    $occupation_status = mysqli_real_escape_string($conn, $_POST['occupation_status']);
    $occupation = mysqli_real_escape_string($conn, $_POST['occupation']);
    $unit_room_floor = mysqli_real_escape_string($conn, $_POST['unit_room_floor']);
    $building_name = mysqli_real_escape_string($conn, $_POST['building_name']);
    $lot = mysqli_real_escape_string($conn, $_POST['lot']);
    $block = mysqli_real_escape_string($conn, $_POST['block']);
    $phase = mysqli_real_escape_string($conn, $_POST['phase']);
    $house_number = mysqli_real_escape_string($conn, $_POST['house_number']);
    $street = mysqli_real_escape_string($conn, $_POST['street']);
    $subdivision = mysqli_real_escape_string($conn, $_POST['subdivision']);
    $zone_no = mysqli_real_escape_string($conn, $_POST['zone_no']);
    $address_type = mysqli_real_escape_string($conn, $_POST['address_type']);

    // Update query
    $sql = "UPDATE residents SET 
            first_name = '$first_name', 
            middle_name = '$middle_name', 
            last_name = '$last_name', 
            suffix = '$suffix', 
            sex = '$sex', 
            birthplace = '$birthplace', 
            birthdate = '$birthdate', 
            age = $age, 
            civil_status = '$civil_status', 
            contact_type = '$contact_type', 
            mothers_name = '$mothers_name', 
            fathers_name = '$fathers_name', 
            contact = '$contact', 
            barangay = '$barangay',
            height = '$height', 
            weight = '$weight', 
            citizenship = '$citizenship', 
            religion = '$religion', 
            occupation_status = '$occupation_status', 
            occupation = '$occupation', 
            unit_room_floor = '$unit_room_floor', 
            building_name = '$building_name', 
            lot = '$lot', 
            block = '$block', 
            phase = '$phase', 
            house_number = '$house_number', 
            street = '$street', 
            subdivision = '$subdivision', 
            zone_no = '$zone_no', 
            address_type = '$address_type' 
            WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        // Redirect back to edit_profiling.php after successful update
        header("Location: edit_profiling.php?id=$id");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }

    // Close connection
    $conn->close();
} else {
    // Redirect if accessed directly without POST request
    header("Location: edit_profiling.php");
    exit();
}
?>
