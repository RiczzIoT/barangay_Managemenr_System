<?php
session_start();

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: ./dashboard.php?id=1");
    } else if ($_SESSION['role'] == 'captain') {
        header("Location: ./captain_dashboard.php?id=2");
    } else if ($_SESSION['role'] == 'staff') {
        header("Location: ./staff_dashboard.php?id=3");
    }
    exit();
}

include './includes/connect.php';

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
    <title>Login</title>
    <link rel="stylesheet" href="./css/stylez.css">
    <link rel="icon" type="image/png" href="./assets/<?= htmlspecialchars($favicon) ?>?v=<?= $cache_buster ?>">
    <style>
       @keyframes fadeInSlideUp {
    0% {
        opacity: 0;
        transform: translateY(30px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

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

.background-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: -1;
}

.login-container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

form {
    background: #ffffffa5;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    text-align: center;
    max-width: 400px;
    width: 100%;
    animation: fadeInSlideUp 1s ease-in-out;
}

form h2 {
    margin-bottom: 20px;
    color: #333;
}

form input {
    display: block;
    width: calc(100% - 22px);
    margin: 0 auto 10px;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 16px;
    box-sizing: border-box;
}

form button {
    width: calc(100% - 22px);
    margin: 10px auto 0;
    padding: 10px 20px;
    border: none;
    background-color: #007bff;
    color: #fff;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    display: block;
}

form button:hover {
    background-color: #0056b3;
}

#blur-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(100px);
    z-index: 9999;

    /* HTML: <div class="loader"></div> */
.loader {
  width: 28px;
  aspect-ratio: 1;
  border-radius: 50%;
  background: #E3AAD6;
  transform-origin: top;
  display: grid;
  animation: l3-0 1s infinite linear;
}
.loader::before,
.loader::after {
  content: "";
  grid-area: 1/1;
  background:#F4DD51;
  border-radius: 50%;
  transform-origin: top;
  animation: inherit;
  animation-name: l3-1;
}
.loader::after {
  background: #F10C49;
  --s:180deg;
}
@keyframes l3-0 {
  0%,20% {transform: rotate(0)}
  100%   {transform: rotate(360deg)}
}
@keyframes l3-1 {
  50% {transform: rotate(var(--s,90deg))}
  100% {transform: rotate(0)}
}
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="./js/page-transitions.min.js" id="page-transitions-js"></script>
</head>
    <body src="Assets/torres.png" class="page-template page-template-elementor_header_footer page page-id-2121 page-parent wp-custom-logo elementor-default elementor-template-full-width elementor-kit-180 elementor-page elementor-page-2121">
    <e-page-transition preloader-type="animation" preloader-animation-type="opposing-nested-spinners" class="e-page-transition--entering">
    </e-page-transition>

<div id="blur-overlay"></div>
    <div class="login-container">
    <form id="loginForm" action="login.php" method="post" enctype="multipart/form-data">
    <?php if ($logo): ?>
            <img src="./assets/<?= htmlspecialchars($logo) ?>" alt="Logo" style="height: 150px; width: auto; margin-right: 10px;">
        <?php endif; ?>
    <h2>Login</h2>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="hidden" name="capture_image" id="capture_image">
    <button type="submit">Login</button>
    <p><a href="forgot_password.php">Forgot Password?</a></p>
    <small>Copyright © Barangay Torres Mapandan 2024</small>
</form>
    </div>
    <script src="./js/image.js"></script>
</body>
</html>
