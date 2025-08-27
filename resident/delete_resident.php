<?php
// Include database connection
include '../includes/connect.php';

// Check if ID is set and valid
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // SQL query to delete resident record
    $sql = "DELETE FROM residents WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        // Delete successful
        echo "Record deleted successfully";
    } else {
        // Error in deletion
        echo "Error deleting record: " . $conn->error;
    }
} else {
    // ID not set or invalid
    echo "Invalid request";
}

// Close the database connection
$conn->close();
?>
