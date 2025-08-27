<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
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

// Fetch current settings
$result = $conn->query("SELECT capture_image, background_image, favicon, logo, security_settings FROM settings WHERE user_id=$user_id");
$settings = $result->fetch_assoc();
$capture_image = $settings ? $settings['capture_image'] : 0;
$background_image = $settings ? $settings['background_image'] : '';
$favicon = $settings ? $settings['favicon'] : '';
$logo = $settings ? $settings['logo'] : '';
$security_settings = $settings ? $settings['security_settings'] : 0;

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
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Main Settings</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content=""><link rel='stylesheet' href='../csz/bootstrap.css'>
<link rel='stylesheet' href='../csz/dataTables.bootstrap4.css'>
<link rel='stylesheet' href='../csz/font-awesome.css'><link rel="stylesheet" href="../csz/style.css">
<link rel="icon" type="image/png" href="../assets/<?= htmlspecialchars($favicon) ?>?v=<?= $cache_buster ?>">
<style>
    main {
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin: 20px auto;
        max-width: 800px;
    }
    main .content {
        margin: 0 auto;
        max-width: 800px;
    }
    main .form-group {
        margin-bottom: 15px;
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }
    main .form-group input,
    main .form-group select,
    main button {
        display: block;
        width: 100%;
        padding: 10px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        box-sizing: border-box;
    }
    main .form-group input[type="file"] {
        padding: 3px;
    }
    main button {
        background-color: #007bff;
        color: white;
        border: none;
        cursor: pointer;
        margin-top: 20px;
    }
    main button:hover {
        background-color: #0056b3;
    }
</style>
</head>
<body>
<!-- partial:index.partial.html -->
 <div id="blur-overlay"></div>
<body class="fixed-nav " id="page-top">
   <!-- Navigation sa left side-->
   <?php if ($role === 'admin'): ?>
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
        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Account">
          <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseComponents" data-parent="#exampleAccordion">
            <i class="fa fa-fw fa-user"></i>
            <span class="nav-link-text">Accounts</span>
          </a>
          <ul class="sidenav-second-level collapse" id="collapseComponents">
            <li>
              <a href="../users/index.php?id=1">View users</a>
            </li>
            <li>
              <a href="../users/users_logs.php?id=1">User Logs</a>
            </li>
          </ul>
        </li>
        <!--end-->
        <li class="nav-item active" data-toggle="tooltip" data-placement="right" title="Settings">
          <a class="nav-link" href="./settings_main.php?id=1">
            <i class="fa fa-fw fa-cogs"></i>
            <span class="nav-link-text">Settings</a>
          </a>
        </li>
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
    <div class="container-fluid ">
      <!---End--->

      <!-- Breadcrumbs-->
      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="../dashboard.php?id=1">Dashboard</a>
        </li>
        <li class="breadcrumb-item">
          <a>Settings</a>
        </li>
      </ol>
      <!--End--->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
      <i class="fa fa-angle-up"></i>
    </a>
  </div>
<?php endif; ?>
<main>
        <div class="content">
            <h1>Admin Settings</h1>
            <form action="update_settings.php?id=1" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="capture_image">Capture Image:</label>
                    <select name="capture_image" id="capture_image">
                        <option value="1" <?= $capture_image ? 'selected' : '' ?>>Enable</option>
                        <option value="0" <?= !$capture_image ? 'selected' : '' ?>>Disable</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="background_image">Upload Background Image:</label>
                    <input type="file" name="background_image" id="background_image" accept="image/*">
                    <?php if ($background_image): ?>
                        <p>Current Image: <a href="<?= htmlspecialchars($background_image) ?>" target="_blank">View</a></p>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="favicon">Upload Favicon (PNG):</label>
                    <input type="file" name="favicon" id="favicon" accept="image/png">
                    <?php if ($favicon): ?>
                        <p>Current Favicon: <a href="<?= htmlspecialchars($favicon) ?>" target="_blank">View</a></p>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="logo">Upload Logo (PNG):</label>
                    <input type="file" name="logo" id="logo" accept="image/png">
                    <?php if ($logo): ?>
                        <p>Current Logo: <a href="<?= htmlspecialchars($logo) ?>" target="_blank">View</a></p>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="security_settings">Security Settings:</label>
                    <select name="security_settings" id="security_settings">
                        <option value="1" <?= $security_settings ? 'selected' : '' ?>>Enable</option>
                        <option value="0" <?= !$security_settings ? 'selected' : '' ?>>Disable</option>
                    </select>
                </div>
                <button type="submit">Save</button>
            </form>
        </div>
    </main>
</div>
<script src='../js/jquery.js'></script>
<script src='../js/popper.js'></script>
<script src='../js/jquery.dataTables.js'></script>
<script src='../js/bootstrap.min.js'></script>
<script src='../js/324234723498.js'></script>
<script src="../js/blur.js"></script>
<?php if ($security_settings): ?><script src="../js/settings.js"></script><?php endif; ?>
<script src='../js/dataTables.bootstrap4.js'></script><script  src="../js/script.js"></script>
  <!-- Footer -->
  <footer style="text-align: center; margin-top: 1px; padding: 20px 0; background-color: #f8f9fa; font-size: 14px;">
    Copyright © Barangay Torres Mapandan 2024
</footer>
</body>
</html>
