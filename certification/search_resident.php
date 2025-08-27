<?php
include '../includes/connect.php';

$query = isset($_GET['query']) ? $_GET['query'] : '';

if ($query) {
    $query = "%$query%";
    $stmt = $conn->prepare("SELECT * FROM residents WHERE CONCAT(id_number, first_name, ' ') LIKE ? LIMIT 1");
    $stmt->bind_param("s", $query);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $resident = $result->fetch_assoc();
        echo json_encode($resident);
    } else {
        echo json_encode(null);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(null);
}
?>
