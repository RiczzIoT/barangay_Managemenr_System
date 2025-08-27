<?php
session_start();
include './includes/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];

    // Check if user exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch user data
        $user = $result->fetch_assoc();
        $name = $user['email'];

        // Generate the password for the zip file
        $zip_password = $email;

        // Generate new password for the user
        $new_password = bin2hex(random_bytes(4)); // 8 characters long
        $new_password_hash = hash('sha256', $new_password);

        // Save new password to database
        $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $update_stmt->bind_param("ss", $new_password_hash, $email);
        $update_stmt->execute();

        // Create a zip file
        $zip = new ZipArchive();
        $zip_file = tempnam(sys_get_temp_dir(), 'password') . '.zip';

        if ($zip->open($zip_file, ZipArchive::CREATE) === TRUE) {
            // Add new password to the zip file
            $zip->addFromString('new_password.txt', "New Password: " . $new_password);
            // Set password for the zip file
            $zip->setPassword($zip_password);
            // Encrypt the file within the zip
            $zip->setEncryptionName('new_password.txt', ZipArchive::EM_AES_256);
            $zip->close();

            // Set headers to trigger file download
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="Email.zip"');
            header('Content-Length: ' . filesize($zip_file));

            // Read the file to download
            readfile($zip_file);

            // Delete the temporary file
            unlink($zip_file);
            exit();
        } else {
            echo "Failed to create zip file.";
        }
    } else {
        echo "Email not found.";
    }
} else {
    
    // Fetch settings for current user
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    // Default user_id or handle the case where user_id is not set
    $user_id = 21; // or handle error
}

$stmt = $conn->prepare("SELECT capture_image, background_image, favicon, logo, security_settings FROM settings WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$background_image = '';
$favicon = '';
if ($result->num_rows > 0) {
    $settings = $result->fetch_assoc();
    $background_image = $settings['background_image'];
    $favicon = $settings['favicon'];
    $logo = $settings ? $settings['logo'] : '';
    $cache_buster = time(); // Forces the browser to refresh the favicon
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="./css/stylez.css">
    <link rel="icon" type="image/png" href="./assets/<?= htmlspecialchars($favicon) ?>?v=<?= $cache_buster ?>">
    <style>
        body {
            <?php if ($background_image) : ?>
                background: url('./assets/<?= htmlspecialchars($background_image) ?>') no-repeat center center fixed;
                background-size: cover;
            <?php else : ?>
                background-color: #f0f0f0;
            <?php endif; ?>
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            height: 100%;
        }
    </style>
    <style>
        .elementor-kit-180 {
            --e-global-color-secondary: #6dcde5;
            --e-global-typography-primary-font-family: "Poppins";
            --e-global-typography-secondary-font-family: "Poppins";
            --e-global-typography-text-font-family: "Poppins";
            --e-global-typography-accent-font-family: "Poppins";
            --e-global-typography-primary-font-size: 80px;
            --e-global-typography-secondary-font-size: 25px;
            --e-global-typography-text-font-size: 16px;
            --e-global-typography-accent-font-size: 25px;
            --e-global-typography-primary-font-weight: 400;
            --e-global-typography-secondary-font-weight: 700;
            --e-global-typography-text-font-weight: 500;
            --e-global-typography-accent-font-weight: 500;
            --e-page-transition-entrance-animation: e-page-transition-fade-out;
            --e-page-transition-exit-animation: e-page-transition-fade-in;
            --e-page-transition-animation-duration: 1000ms;
            --e-preloader-animation-duration: 500ms;
            --e-preloader-delay: 1ms;
            --e-preloader-color: var(--e-global-color-secondary);
            --e-preloader-size: 50px;
        }

        .elementor-kit-180 a {
            color: var(--e-global-color-accent);
        }

        @media (max-width: 1024px) {
            .elementor-kit-180 {
                --e-global-typography-secondary-font-size: 20px;
                --e-global-typography-text-font-size: 14px;
                --e-global-typography-accent-font-size: 18px;
            }
        }

        @media (max-width: 767px) {
            .elementor-kit-180 {
                --e-global-typography-primary-font-size: 62px;
                --e-global-typography-secondary-font-size: 18px;
                --e-global-typography-accent-font-size: 16px;
            }
        }
    </style>
</head>
<body class="fixed-nav sticky-footer bg-dark elementor-kit-180 elementor-page" id="page-top">
<e-page-transition preloader-type="animation" preloader-animation-type="opposing-nested-spinners" class="e-page-transition--entering">
</e-page-transition>
    <div class="login-container">
        <form action="forgot_password.php" method="post">
        <?php if ($logo): ?>
            <img src="./assets/<?= htmlspecialchars($logo) ?>" alt="Logo" style="height: 200px; width: auto; margin-bottom: 20px;">
        <?php endif; ?>
            <h2>Forgot Password</h2>
            <input type="email" name="email" placeholder="Enter your email" required>
            <button type="submit">Reset Now</button>
        </form>
    </div>
    <script src="./js/page-transitions.min.js" id="page-transitions-js"></script>
</body>
</html>
<?php
}
?>