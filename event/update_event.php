<?php
include('../includes/connect.php');

$id = $_POST['id'];
$title = $_POST['title'];
$start = $_POST['start'];
$end = $_POST['end'];
$description = $_POST['description'];
$color = $_POST['color'];

$sql = "UPDATE events SET title = ?, start_date = ?, end_date = ?, description = ?, color = ? WHERE id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param('sssssi', $title, $start, $end, $description, $color, $id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
  echo json_encode(['status' => 'success']);
} else {
  echo json_encode(['status' => 'error']);
}

$stmt->close();
?>
