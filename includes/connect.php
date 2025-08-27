<?php
// connect.php

$servername = "localhost";
$username = "root";
$password = ""; // Password ng iyong MySQL server
$dbname = "barangay_management"; // Pangalan ng iyong database

// Gumawa ng connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Surin kung may error sa connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>