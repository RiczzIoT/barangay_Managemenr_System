<?php
session_start();
include '../includes/connect.php';

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role']; // Get the role from the session

// Check if `id` is set and valid
$user_id_from_url = isset($_GET['id']) ? $_GET['id'] : null;

if ($user_id_from_url === null || !is_numeric($user_id_from_url) || $user_id_from_url < 1) {
    // Show 404 error
    http_response_code(404);
    include('../404.php');
    exit();
}

// Fetch user details from the database
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id_from_url);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    // Show 404 error if user not found
    http_response_code(404);
    include('../404.php');
    exit();
}

// Check if user is trying to update details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update user details
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $suffix = $_POST['suffix'];
    $age = $_POST['age'];
    $birthdate = $_POST['birthdate'];
    $barangay = $_POST['barangay'];

    // Check if a new profile picture is uploaded
    if ($_FILES['profile_picture']['error'] === 0) {
        $profile_picture = $_FILES['profile_picture']['name'];
        $target_dir = "../Profile_pictures/";
        $target_file = $target_dir . basename($profile_picture);
        // Move uploaded file to target directory
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file);
    } else {
        $profile_picture = $user['profile_picture'];
    }

    // Check if password is provided and hash it
    if (!empty($_POST['password'])) {
        $password = $_POST['password'];
        $password_hash = hash('sha256', $password);
    } else {
        $password_hash = $user['password']; // Keep the current password if not changed
    }

    // Prevent changing role if user is admin
    if ($user['role'] === 'admin') {
        $role = 'admin';
    }

    // Update query
    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, password = ?, role = ?, middlename = ?, lastname = ?, suffix = ?, age = ?, birthdate = ?, barangay = ?, profile_picture = ? WHERE id = ?");
    $stmt->bind_param("sssssssissss", $name, $email, $password_hash, $role, $middlename, $lastname, $suffix, $age, $birthdate, $barangay, $profile_picture, $user_id_from_url);
    $stmt->execute();

    header("Location: index.php?id=1");
    exit();
}

// Fetch current settings (assuming this part is correct)
$result = $conn->query("SELECT capture_image, background_image, favicon, logo, security_settings FROM settings WHERE user_id=$user_id");
$settings = $result->fetch_assoc();
$capture_image = $settings ? $settings['capture_image'] : 0;
$background_image = $settings ? $settings['background_image'] : '';
$favicon = $settings ? $settings['favicon'] : '';
$logo = $settings ? $settings['logo'] : '';
$security_settings = $settings ? $settings['security_settings'] : 0;
$cache_buster = time(); // Forces the browser to refresh the favicon

// Fetch the user's details
$stmt = $conn->prepare("SELECT name, profile_picture FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();
$name = $user_data ? $user_data['name'] : '';
$profile_picture = $user_data ? $user_data['profile_picture'] : '';

// Check user role
if ($role === 'admin' || $role === 'mayor' || $role === 'staff') {
  // Continue to the dashboard
} else {
  // Redirect if the user role is not allowed
  header("Location: ../dashboard.php?id=1");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel='stylesheet' href='../csz/bootstrap.css'>
  <link rel='stylesheet' href='../csz/dataTables.bootstrap4.css'>
  <link rel='stylesheet' href='../csz/font-awesome.css'>
  <link rel="stylesheet" href="../csz/style.css">
  <link rel="icon" type="image/png" href="../assets/<?= htmlspecialchars($favicon) ?>?v=<?= $cache_buster ?>">
  <link rel="stylesheet" href="../csz/blur.css">
  <style>
    main {
    max-width: 1200px;
    margin: auto;
}

main h2 {
    text-align: center;
}

main form {
    display: flex;
    flex-direction: column;
    align-items: center;
}

main .row {
    display: flex;
    width: 100%;
    justify-content: space-between;
    margin-bottom: 20px;
}

main .row.center {
    justify-content: center;
}

main .row.right {
    justify-content: flex-end;
}

main .column {
    flex: 1;
    margin: 0 10px;
    display: flex;
    flex-direction: column;
}

main label {
    margin-bottom: 5px;
}

main input, select, button {
    margin-bottom: 10px;
    padding: 10px;
    font-size: 1em;
    width: 100%;
}

main button {
    padding: 10px 20px;
}

  </style>
</head>
<body>
<div id="blur-overlay"></div>
<!-- partial:index.partial.html -->
<body class="fixed-nav sticky-footer bg-dark" id="page-top">
   <!-- Navigation sa left side-->
 <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top" id="mainNav">
    <a class="navbar-brand" href="../dashboard.php?id=1">
        <?php if ($logo): ?>
            <img src="../assets/<?= htmlspecialchars($logo) ?>" alt="Logo" style="height: 40px; width: auto; margin-right: 10px;">
        <?php endif; ?>
        Barangay Torres
    </a>
    <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!--dashboard--->
    <div class="collapse navbar-collapse" id="navbarResponsive">
      <ul class="navbar-nav navbar-sidenav" id="exampleAccordion">
        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Dashboard">
          <a class="nav-link" href="../dashboard.php?id=1">
            <i class="fa fa-fw fa-dashboard"></i>
            <span class="nav-link-text">Dashboard</span>
          </a>
        </li>
        <!--end-->

        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Residents">
          <a class="nav-link" href="../resident/index.php?id=1">
            <i class="fa fa-fw fa-group"></i>
            <span class="nav-link-text">Residents</a>
          </a>
        </li>

        <!--Officials-->
        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Officials">
          <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseComponent" data-parent="#exampleAccordion">
            <i class="fa fa-fw fa-sitemap"></i>
            <span class="nav-link-text">Officials</span>
          </a>
          <ul class="sidenav-second-level collapse" id="collapseComponent">
            <li>
              <a href="../officials/index.php?id=1">View officials</a>
            </li>
            <li>
              <a href="../officials/add_officials.php?id=1">Add officials</a>
            </li>
            <li>
              <a href="../officials/list_officials.php?id=1">List</a>
            </li>
          </ul>
        </li>
        <!--end-->

        <!--Certifications-->
        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Certifications">
          <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseExamplePages" data-parent="#exampleAccordion">
            <i class="fa fa-fw fa-certificate"></i>
            <span class="nav-link-text">Services</span>
          </a>
          <ul class="sidenav-second-level collapse" id="collapseExamplePages">
            <li>
              <a href="../certification/permit.php?id=1">Permit</a>
            </li>
            <li>
              <a href="../certification/clearance.php?id=1">Clearance</a>
            </li>
            <li>
              <a href="../certification/residency.php?id=1">Residency</a>
            </li>
            <li>
              <a href="../certification/indigency.php?id=1">Indigency</a>
            </li>
            <li>
              <a href="../certification/no_psa.php?id=1">No_psa</a>
            </li>
            <li>
              <a href="../certification/blotter.php?id=1">Blotter</a>
            </li>
          </ul>
        </li>
        <!--end-->
        <!--Accounts-->

        <li class="nav-item active" data-toggle="tooltip" data-placement="right" title="Account">
          <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseComponents" data-parent="#exampleAccordion">
            <i class="fa fa-fw fa-user"></i>
            <span class="nav-link-text">Accounts</span>
          </a>
          <ul class="sidenav-second-level collapse" id="collapseComponents">
            <li>
              <a href="./index.php?id=1">View users</a>
            </li>
            <?php if ($role === 'admin'): ?>
            <li>
              <a href="./users_logs.php?id=1">User Logs</a>
            </li>
            <?php endif; ?>
          </ul>
        </li>
        <!--end-->
        <?php if ($role === 'admin'): ?>
        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Settings">
          <a class="nav-link" href="../Settings/settings_main.php?id=1">
            <i class="fa fa-fw fa-cogs"></i>
            <span class="nav-link-text">Settings</a>
          </a>
        </li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav sidenav-toggler">
  <li class="nav-item">
    <a class="nav-link text-center" id="sidenavToggler">
      <i class="fa fa-fw fa-angle-left"></i>
    </a>
  </li>
</ul>
      <!--end--->
      
      <!--Logout--->
      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <a class="nav-link" data-toggle="modal" data-target="#exampleModal">
            <i class="fa fa-fw fa-sign-out"></i>Logout</a>
        </li>
      </ul>
    </div>
  </nav>
  <div class="content-wrapper custom-bg">
    <div class="container-fluid">
      <!---End--->

      <!-- Breadcrumbs-->
      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="../dashboard.php?id=1">Dashboard</a>
        </li>
        <li class="breadcrumb-item">
          <a href="./index.php?id=1">List</a>
        </li>
        <li class="breadcrumb-item">
          <a>Edit</a>
        </li>
      </ol>
      <!--End--->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
      <i class="fa fa-angle-up"></i>
    </a>
    <!-- Logout Modal
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
            <a class="btn btn-primary" href="../logout.php?id=1">Logout</a>
          </div>
        </div>
      </div>
    </div>-->
  </div>
</body>
<main>
    <h2>Edit User</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="row center">
            <div class="column">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div class="column">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password">
            </div>
        </div>
        <div class="row">
            <div class="column">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            <div class="column">
                <label for="middlename">Middle Name:</label>
                <input type="text" id="middlename" name="middlename" value="<?= htmlspecialchars($user['middlename']) ?>">
            </div>
            <div class="column">
                <label for="lastname">Last Name:</label>
                <input type="text" id="lastname" name="lastname" value="<?= htmlspecialchars($user['lastname']) ?>">
            </div>
            <div class="column">
                <label for="suffix">Suffix:</label>
                <input type="text" id="suffix" name="suffix" value="<?= htmlspecialchars($user['suffix']) ?>">
            </div>
        </div>
        <div class="row">
            <div class="column">
                <label for="birthdate">Birthdate:</label>
                <input type="date" id="birthdate" name="birthdate" value="<?= htmlspecialchars($user['birthdate']) ?>" required>
            </div>
            <div class="column">
                <label for="age">Age:</label>
                <input type="number" id="age" name="age" value="<?= htmlspecialchars($user['age']) ?>">
            </div>
            <div class="column">
            <label for="role">Role:</label>
                <select id="role" name="role" required>
                    <?php if ($role === 'admin'): ?>
                        <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="staff" <?= $user['role'] == 'staff' ? 'selected' : '' ?>>Staff</option>
                        <option value="mayor" <?= $user['role'] == 'mayor' ? 'selected' : '' ?>>mayor</option>
                    <?php elseif ($role === 'mayor'): ?>
                        <option value="staff" <?= $user['role'] == 'staff' ? 'selected' : '' ?>>Staff</option>
                        <option value="mayor" <?= $user['role'] == 'mayor' ? 'selected' : '' ?>>mayor</option>
                    <?php elseif ($role === 'staff'): ?>
                        <option value="staff" <?= $user['role'] == 'staff' ? 'selected' : '' ?>>Staff</option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="column">
                <label for="barangay">Barangay:</label>
                <input type="text" id="barangay" name="barangay" value="<?= htmlspecialchars($user['barangay']) ?>">
            </div>
        </div>
        <div class="row center">
            <div class="column">
                <label for="profile_picture">Profile Picture:</label>
                <input type="file" id="profile_picture" name="profile_picture">
            </div>
        </div>
        <div class="row right">
            <button type="submit">Update User</button>
        </div>
    </form>
</main>
<script src='../js/jquery.js'></script>
<script src='../js/popper.js'></script>
<script src='../js/bootstrap.min.js'></script>
<script src="../js/script.js"></script>
<script src="../js/blur.js"></script>
<script src='../js/324234723498.js'></script>
<?php if ($security_settings): ?><script src="../js/settings.js"></script><?php endif; ?>
  <script>
    // Function to handle logout click
function preventLogout(event) {
    event.preventDefault(); // Prevent the default logout action
    alert('You will not log out this page.'); // Display the alert message
}

// Attach event listener sa logout button
document.querySelector('.nav-link[data-target="#exampleModal"]').addEventListener('click', preventLogout);
  </script>
        <!-- Footer -->
<footer style="text-align: center; margin-top: 318px; padding: 20px 0; background-color: #f8f9fa; font-size: 14px;">
    Copyright © Barangay Torres Mapandan 2024
</footer>
</body>
</html>
