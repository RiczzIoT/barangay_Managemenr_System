<?php
include '../includes/connect.php';
include '../qr/qrlib.php'; // Make sure this path is correct to include qrlib.php

if (isset($_POST['insert'])) {
    // Collecting form data
    $id_number = $_POST['id_number'];
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $suffix = $_POST['suffix'];
    $sex = $_POST['sex'];
    $birthplace = $_POST['birthplace'];
    $birthdate = $_POST['birthdate'];
    $age = $_POST['age'];
    $barangay = $_POST['barangay'];
    $mothers_name = $_POST['mothers_name'];
    $fathers_name = $_POST['fathers_name'];
    $civil_status = $_POST['civil_status'];
    $contact_type = $_POST['contact_type'];
    $contact = $_POST['contact'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $citizenship = $_POST['citizenship'];
    $religion = $_POST['religion'];
    $occupation_status = $_POST['occupation_status'];
    $occupation = $_POST['occupation'];
    $adding_occupation = $_POST['adding_occupation'];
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

    // Handle profile picture upload
    $profile_picture = '';
    if (!empty($_FILES['profile_picture']['name'])) {
        $target_dir = "../uploads/";
        $profile_picture = $target_dir . basename($_FILES["profile_picture"]["name"]);
        if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $profile_picture)) {
            // File uploaded successfully
        } else {
            echo "Sorry, there was an error uploading your file.";
            exit;
        }
    }

    // Generating QR code
    $qrData = "$id_number\n" .
          "First Name: $first_name\n" .
          "Middle Name: $middle_name\n" .
          "Last Name: $last_name\n" .
          "Suffix: $suffix\n" .
          "Sex: $sex\n" .
          "Birthplace: $birthplace\n" .
          "Birthdate: $birthdate\n" .
          "Age: $age\n" .
          "barangay: $barangay\n" .
          "mothers_name: $mothers_name\n" .
          "fathers_name: $fathers_name\n" .
          "Civil Status: $civil_status\n" .
          "Contact: $contact_type - $contact\n" .
          "Height: $height\n" .
          "Weight: $weight\n" .
          "Citizenship: $citizenship\n" .
          "Religion: $religion\n" .
          "Occupation: $occupation_status - $occupation\n" .
          "Address: $house_number $street, $subdivision, $zone_no\n";
    $qrFileName = '../qr-codes/' . uniqid() . '.png';
    QRcode::png($qrData, $qrFileName);

    // Insert query
    $sql = "INSERT INTO residents (id_number, first_name, middle_name, last_name, suffix, sex, birthplace, birthdate, age, barangay, mothers_name, fathers_name, civil_status, contact_type, contact, height, weight, citizenship, religion, occupation_status, occupation, adding_occupation, unit_room_floor, building_name, lot, block, phase, house_number, street, subdivision, zone_no, address_type, profile_picture, qr_code) 
            VALUES ('$id_number', '$first_name', '$middle_name', '$last_name', '$suffix', '$sex', '$birthplace', '$birthdate', '$age', '$barangay', '$mothers_name', '$fathers_name', '$civil_status', '$contact_type', '$contact', '$height', '$weight', '$citizenship', '$religion', '$occupation_status', '$occupation', '$adding_occupation', '$unit_room_floor', '$building_name', '$lot', '$block', '$phase', '$house_number', '$street', '$subdivision', '$zone_no', '$address_type', '$profile_picture', '$qrFileName')";

    if (mysqli_query($conn, $sql)) {
        echo "New record created successfully. <br>";
        echo "<img src='$qrFileName'>";
        echo "<br><img src='$profile_picture'>";
        
        // Redirect to index.php
        header("Location: ./index.php?id=1");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
