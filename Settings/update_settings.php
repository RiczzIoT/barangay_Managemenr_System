<?php
session_start();

// Redirect if user is not logged in or does not have the appropriate role
$allowed_roles = ['admin', 'captain', 'staff'];
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    header("Location: ../index.php");
    exit();
}

include '../includes/connect.php';

// Initialize variables
$user_id = $_SESSION['user_id'];
$capture_image = isset($_POST['capture_image']) ? $_POST['capture_image'] : '';
$security_settings = isset($_POST['security_settings']) ? $_POST['security_settings'] : 0;
$background_image = '';
$favicon = '';
$logo = '';

// Function to handle file uploads
function handleFileUpload(&$target_file, $file_key) {
    if ($_FILES[$file_key]['name']) {
        $target_file = '../assets/' . basename($_FILES[$file_key]['name']);
        move_uploaded_file($_FILES[$file_key]['tmp_name'], $target_file);
    }
}

// Handle file uploads for background image, favicon, and logo
handleFileUpload($background_image, 'background_image');
handleFileUpload($favicon, 'favicon');
handleFileUpload($logo, 'logo');

// Check if settings exist for this user
$result = $conn->query("SELECT * FROM settings WHERE user_id=$user_id");

if ($result->num_rows > 0) {
    // Update existing settings
    $sql = "UPDATE settings SET capture_image='$capture_image', security_settings='$security_settings'";
    if ($background_image) $sql .= ", background_image='$background_image'";
    if ($favicon) $sql .= ", favicon='$favicon'";
    if ($logo) $sql .= ", logo='$logo'";
    $sql .= " WHERE user_id=$user_id";
    
    if ($conn->query($sql) === TRUE) {
        echo "Settings updated successfully!";
    } else {
        echo "Error updating settings: " . $conn->error;
    }
} else {
    // Insert new settings
    $sql = "INSERT INTO settings (user_id, capture_image, security_settings";

    if ($background_image) {
        $sql .= ", background_image";
    }
    if ($favicon) {
        $sql .= ", favicon";
    }
    if ($logo) {
        $sql .= ", logo";
    }

    $sql .= ") VALUES ($user_id, '$capture_image', '$security_settings'";

    if ($background_image) {
        $sql .= ", '$background_image'";
    }
    if ($favicon) {
        $sql .= ", '$favicon'";
    }
    if ($logo) {
        $sql .= ", '$logo'";
    }

    $sql .= ")";

    if ($conn->query($sql) === TRUE) {
        echo "New settings created successfully!";
    } else {
        echo "Error creating new settings: " . $conn->error;
    }
}

header("Location: ./settings_main.php?id=1" . $_SESSION['role_id']); // Redirect based on role-specific settings page
exit();
?>
