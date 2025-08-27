<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

include '../includes/connect.php';

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role']; // Get the role from the session

// Check if `id` is set and valid
$page_id = isset($_GET['id']) ? $_GET['id'] : null;

if ($page_id === null || !is_numeric($page_id) || $page_id < 1) {
    // Show 404 error
    http_response_code(404);
    include('../404.php'); // Assuming you have a 404.php file for error page
    exit();
}
// Kunin ang ID ng resident na naka-edit
$id = $_GET['id'];

// Query para kunin ang information ng resident na may ID na ito
$sql = "SELECT * FROM residents WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

// Fetch current settings
$stmt = $conn->prepare("SELECT favicon, logo, security_settings FROM settings WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$settings = $result->fetch_assoc();
$favicon = $settings ? $settings['favicon'] : '';
$logo = $settings ? $settings['logo'] : '';
$security_settings = $settings ? $settings['security_settings'] : 0;
$cache_buster = time(); // Forces the browser to refresh the favicon

// Check user role
if ($role === 'admin' || $role === 'captain' || $role === 'staff') {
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
  <title>Editor</title>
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
    display: flex;
    flex-direction: column;
    align-items: center;
    margin: 20px;
}

.container {
    width: 100%;
    max-width: 1200px;
    padding: 20px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    border-radius: 5px;
    background-color: #fff;
}

h1 {
    text-align: center;
    margin-bottom: 20px;
}

form {
    width: 100%;
}

.form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 15px;
}

.form-group label {
    margin-bottom: 5px;
}

.form-group input {
    padding: 10px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 100%;
    box-sizing: border-box;
}

main button,
input[type="submit"] {
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    margin-top: 20px;
}

main button:hover,
input[type="submit"]:hover {
    background-color: #0056b3;
}

.row {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 20px;
}

.column {
    flex: 1;
    min-width: 250px;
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

        <li class="nav-item active" data-toggle="tooltip" data-placement="right" title="Residents">
          <a class="nav-link" href="./index.php?id=1">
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
        <!-- Accounts - Only for Admin -->
        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Account">
          <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseComponents" data-parent="#exampleAccordion">
            <i class="fa fa-fw fa-user"></i>
            <span class="nav-link-text">Accounts</span>
          </a>
          <ul class="sidenav-second-level collapse" id="collapseComponents">
            <li>
              <a href="../users/index.php?id=1">View users</a>
            </li>
            <?php if ($role === 'admin'): ?>
            <li>
              <a href="../users/users_logs.php?id=1">User Logs</a>
            </li>
            <?php endif; ?>
          </ul>
        </li>
        <!--end-->

        <!--end-->
        <?php if ($role === 'admin'): ?>
        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Settings">
          <a class="nav-link" href="../Settings/settings_main.php?id=1">
            <i class="fa fa-fw fa-cogs"></i>
            <span class="nav-link-text">Settings</a>
          </a>
        </li>
        <?php endif; ?>
        <!--end-->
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
  <!-- Logout Modal-->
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
    </div>
  <div class="content-wrapper custom-bg">
    <div class="container-fluid">
      <!---End--->
      <!-- Breadcrumbs-->
      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="../dashboard.php?id=1">Dashboard</a>
        </li>
        <li class="breadcrumb-item">
          <a href="./index.php?id=1">Residents</a>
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
  </div>
</body>
<main>
    <div class="container">
        <h1>Edit Resident Information</h1>
        <form action="update_resident.php" method="post">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <!-- Personal Information -->
            <div class="row">
                <div class="column form-group">
                    <label for="first_name">First Name:</label>
                    <input type="text" id="first_name" name="first_name" value="<?php echo $row['first_name']; ?>">
                </div>
                <div class="column form-group">
                    <label for="middle_name">Middle Name:</label>
                    <input type="text" id="middle_name" name="middle_name" value="<?php echo $row['middle_name']; ?>">
                </div>
                <div class="column form-group">
                    <label for="last_name">Last Name:</label>
                    <input type="text" id="last_name" name="last_name" value="<?php echo $row['last_name']; ?>">
                </div>
                <div class="column form-group">
                    <label for="suffix">Suffix:</label>
                    <input type="text" id="suffix" name="suffix" value="<?php echo $row['suffix']; ?>">
                </div>
            </div>
            <div class="row">
                <div class="column form-group">
                    <label for="sex">Sex:</label>
                    <input type="text" id="sex" name="sex" value="<?php echo $row['sex']; ?>">
                </div>
                <div class="column form-group">
                    <label for="birthplace">Birth Place:</label>
                    <input type="text" id="birthplace" name="birthplace" value="<?php echo $row['birthplace']; ?>">
                </div>
                <div class="column form-group">
                    <label for="birthdate">Birthdate:</label>
                    <input type="date" id="birthdate" name="birthdate" value="<?php echo $row['birthdate']; ?>">
                </div>
                <div class="column form-group">
                    <label for="age">Age:</label>
                    <input type="number" id="age" name="age" value="<?php echo $row['age']; ?>">
                </div>
                <div class="column form-group">
                    <label for="civil_status">Civil Status:</label>
                    <input type="text" id="civil_status" name="civil_status" value="<?php echo $row['civil_status']; ?>">
                </div>
                <div class="column form-group">
                    <label for="barangay">Barangay:</label>
                    <input type="text" id="barangay" name="barangay" value="<?php echo $row['barangay']; ?>">
                </div>
            </div>

            <!-- Contact Information -->
            <div class="row">
                <div class="column form-group">
                    <label for="contact_type">Contact Type:</label>
                    <input type="text" id="contact_type" name="contact_type" value="<?php echo $row['contact_type']; ?>">
                </div>
                <div class="column form-group">
                    <label for="contact">Contact:</label>
                    <input type="text" id="contact" name="contact" value="<?php echo $row['contact']; ?>">
                </div>
                <div class="column form-group">
                    <label for="height">Height:</label>
                    <input type="text" id="height" name="height" value="<?php echo $row['height']; ?>">
                </div>
                <div class="column form-group">
                    <label for="weight">Weight:</label>
                    <input type="text" id="weight" name="weight" value="<?php echo $row['weight']; ?>">
                </div>
            </div>

            <!-- Address Information -->
            <div class="row">
                <div class="column form-group">
                    <label for="citizenship">Citizenship:</label>
                    <input type="text" id="citizenship" name="citizenship" value="<?php echo $row['citizenship']; ?>">
                </div>
                <div class="column form-group">
                    <label for="religion">Religion:</label>
                    <input type="text" id="religion" name="religion" value="<?php echo $row['religion']; ?>">
                </div>
                <div class="column form-group">
                    <label for="occupation_status">Occupation Status:</label>
                    <input type="text" id="occupation_status" name="occupation_status" value="<?php echo $row['occupation_status']; ?>">
                </div>
                <div class="column form-group">
                    <label for="occupation">Occupation:</label>
                    <input type="text" id="occupation" name="occupation" value="<?php echo $row['occupation']; ?>">
                </div>
                <div class="column form-group">
                    <label for="mothers_name">Mother Name:</label>
                    <input type="text" id="mothers_name" name="mothers_name" value="<?php echo $row['mothers_name']; ?>">
                </div>
                <div class="column form-group">
                    <label for="fathers_name">Father Name:</label>
                    <input type="text" id="fathers_name" name="fathers_name" value="<?php echo $row['fathers_name']; ?>">
                </div>
            </div>

            <!-- Address Details -->
            <div class="row">
                <div class="column form-group">
                    <label for="unit_room_floor">Unit/Room/Floor:</label>
                    <input type="text" id="unit_room_floor" name="unit_room_floor" value="<?php echo $row['unit_room_floor']; ?>">
                </div>
                <div class="column form-group">
                    <label for="building_name">Building Name:</label>
                    <input type="text" id="building_name" name="building_name" value="<?php echo $row['building_name']; ?>">
                </div>
                <div class="column form-group">
                    <label for="lot">Lot:</label>
                    <input type="text" id="lot" name="lot" value="<?php echo $row['lot']; ?>">
                </div>
                <div class="column form-group">
                    <label for="block">Block:</label>
                    <input type="text" id="block" name="block" value="<?php echo $row['block']; ?>">
                </div>
                <div class="column form-group">
                    <label for="phase">Phase:</label>
                    <input type="text" id="phase" name="phase" value="<?php echo $row['phase']; ?>">
                </div>
                <div class="column form-group">
                    <label for="house_number">House Number:</label>
                    <input type="text" id="house_number" name="house_number" value="<?php echo $row['house_number']; ?>">
                </div>
                <div class="column form-group">
                    <label for="street">Street:</label>
                    <input type="text" id="street" name="street" value="<?php echo $row['street']; ?>">
                </div>
                <div class="column form-group">
                    <label for="subdivision">Subdivision:</label>
                    <input type="text" id="subdivision" name="subdivision" value="<?php echo $row['subdivision']; ?>">
                </div>
                <div class="column form-group">
                    <label for="zone_no">Zone No:</label>
                    <input type="text" id="zone_no" name="zone_no" value="<?php echo $row['zone_no']; ?>">
                </div>

                <div class="column form-group">
    <label for="address_type">Address Type:</label>
    <select id="address_type" name="address_type">
        <option value=""></option>
        <option value="Permanent" <?php if ($row['address_type'] == 'Permanent') echo 'selected'; ?>>Permanent</option>
        <option value="Present" <?php if ($row['address_type'] == 'Present') echo 'selected'; ?>>Present</option>
        <option value="Birth Place" <?php if ($row['address_type'] == 'Birth Place') echo 'selected'; ?>>Birth Place</option>
    </select>
</div>
</div>
            </div>

            <div class="form-group">
                <input type="submit" value="Update Information">
            </div>
        </form>
    </div>
</main>

<script src='../js/jquery.js'></script>
<script src='../js/popper.js'></script>
<script src='../js/bootstrap.min.js'></script>
<script src="../js/script.js"></script>
<script src="../js/blur.js"></script>
<script src='../js/324234723498.js'></script>
<?php if ($security_settings): ?><script src="../js/settings.js"></script><?php endif; ?>
    <!-- Footer -->
<footer style="text-align: center; margin-top: 0px; padding: 20px 0; background-color: #f8f9fa; font-size: 14px;">
    Copyright © Barangay Torres Mapandan 2024
</footer>
</body>
</html>
<?php
} else {
    echo "Resident not found.";
}
?>