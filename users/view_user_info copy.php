<?php
session_start();
include '../includes/connect.php';

// Check if `id` is set and valid
$user_id = isset($_GET['id']) ? $_GET['id'] : null;

if ($user_id === null || !is_numeric($user_id) || $user_id < 1) {
    // Show 404 error
    http_response_code(404);
    include('../404.php');
    exit();
}

// Fetch user details from the database
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    // Show 404 error
    http_response_code(404);
    include('../404.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User</title>
    <style>
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        .profile-info {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
        }

        .profile-info img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 2px solid #ccc;
            margin-right: 20px;
        }

        .user-details {
            flex-grow: 1;
        }

        .user-details h1 {
            margin: 0;
            font-size: 24px;
        }

        .user-details p {
            margin: 5px 0;
            font-size: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="profile-info">
            <img src="<?= htmlspecialchars($user['profile_picture'] ? '../Profile_pictures/' . $user['profile_picture'] : 'placeholder.png') ?>" alt="Profile Picture">
            <div class="user-details">
                <h1><?= htmlspecialchars($user['name']) ?></h1>
                <p>Email: <?= htmlspecialchars($user['email']) ?></p>
                <p>Role: <?= htmlspecialchars($user['role']) ?></p>
                <p>Middle Name: <?= htmlspecialchars($user['middlename']) ?></p>
                <p>Last Name: <?= htmlspecialchars($user['lastname']) ?></p>
                <p>Suffix: <?= htmlspecialchars($user['suffix']) ?></p>
                <p>Age: <?= htmlspecialchars($user['age']) ?></p>
                <p>Barangay: <?= htmlspecialchars($user['barangay']) ?></p>
            </div>
        </div>
    </div>
</body>
</html>