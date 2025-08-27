<?php
include('../includes/connect.php');

$id = $_POST['id'];

$sql = "DELETE FROM events WHERE id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
  echo json_encode(['status' => 'success']);
} else {
  echo json_encode(['status' => 'error']);
}

$stmt->close();
?>
