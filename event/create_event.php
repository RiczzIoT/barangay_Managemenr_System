<?php
include('../includes/connect.php');

$title = $_POST['title'];
$start = $_POST['start'];
$end = $_POST['end'];
$description = $_POST['description'];
$color = $_POST['color'];

$sql = "INSERT INTO events (title, start_date, end_date, description, color) VALUES (?, ?, ?, ?, ?)";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param('sssss', $title, $start, $end, $description, $color);
$stmt->execute();

if ($stmt->affected_rows > 0) {
  echo json_encode(['status' => 'success']);
} else {
  echo json_encode(['status' => 'error']);
}

$stmt->close();
?>
