<?php
include '../includes/connect.php';

// Fetch data from the database
$query = "SELECT full_name, position, profile_picture FROM barangay_officials";
$result = mysqli_query($conn, $query);
$officials = [];

while ($row = mysqli_fetch_assoc($result)) {
    $officials[] = $row;
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay Organizational Chart</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="council">
        <div class="council-header">
            <h1>TORRES BARANGAY COUNCIL</h1>
        </div>

        <!-- Top level: Punong Barangay -->
        <div class="row head">
            <?php if (!empty($officials) && isset($officials[0])): ?>
                <div class="member">
                    <img src="../officials_dat/<?php echo htmlspecialchars($officials[0]['profile_picture']); ?>" alt="<?php echo htmlspecialchars($officials[0]['full_name']); ?>">
                    <h2><?php echo htmlspecialchars($officials[0]['full_name']); ?></h2>
                    <p><?php echo htmlspecialchars($officials[0]['position']); ?></p>
                </div>
            <?php else: ?>
                <p>No officials found.</p>
            <?php endif; ?>
            <div class="line vertical" id="line-head"></div>
        </div>

        <!-- Second level: Secretary and Treasurer -->
        <div class="row top-tier">
            <?php for ($i = 1; $i < 3 && $i < count($officials); $i++): ?>
                <div class="member">
                    <img src="../officials_dat/<?php echo htmlspecialchars($officials[$i]['profile_picture']); ?>" alt="<?php echo htmlspecialchars($officials[$i]['full_name']); ?>">
                    <h3><?php echo htmlspecialchars($officials[$i]['full_name']); ?></h3>
                    <p><?php echo htmlspecialchars($officials[$i]['position']); ?></p>
                </div>
            <?php endfor; ?>
            <div class="line horizontal" id="line-top"></div>
            <div class="line vertical" id="line-top-1"></div>
            <div class="line vertical" id="line-top-2"></div>
        </div>

        <!-- Third level: Other Members -->
        <div class="row mid-tier">
            <?php for ($i = 3; $i < 11 && $i < count($officials); $i++): ?>
                <div class="member">
                    <img src="../officials_dat/<?php echo htmlspecialchars($officials[$i]['profile_picture']); ?>" alt="<?php echo htmlspecialchars($officials[$i]['full_name']); ?>">
                    <h3><?php echo htmlspecialchars($officials[$i]['full_name']); ?></h3>
                    <p><?php echo htmlspecialchars($officials[$i]['position']); ?></p>
                </div>
            <?php endfor; ?>
        </div>

        <!-- Fourth level: Additional Members -->
        <div class="row bottom-tier">
            <?php for ($i = 11; $i < count($officials); $i++): ?>
                <div class="member">
                    <img src="../officials_dat/<?php echo htmlspecialchars($officials[$i]['profile_picture']); ?>" alt="<?php echo htmlspecialchars($officials[$i]['full_name']); ?>">
                    <h3><?php echo htmlspecialchars($officials[$i]['full_name']); ?></h3>
                    <p><?php echo htmlspecialchars($officials[$i]['position']); ?></p>
                </div>
            <?php endfor; ?>
            <div class="line horizontal" id="line-bottom"></div>
        </div>
    </div>
</body>
</html>
