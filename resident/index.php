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
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Residents</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content=""><link rel='stylesheet' href='../csz/bootstrap.css'>
<link rel='stylesheet' href='../csz/dataTables.bootstrap4.css'>
<link rel='stylesheet' href='../csz/font-awesome.css'><link rel="stylesheet" href="../csz/s.css">
<link rel="stylesheet" href="./randomstyle.css">
<link rel="icon" type="image/png" href="../assets/<?= htmlspecialchars($favicon) ?>?v=<?= $cache_buster ?>">
<!--<link rel="stylesheet" href="../csz/blur.css">-->
</head>
<body>
<div id="blur-overlay"></div>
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
        <!-- Settings - Only for Admin -->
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
          <a>Residents</a>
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
    <h1>RESIDENT LIST</h1>
    <input type="text" id="searchBar" onkeyup="searchTable()" placeholder="Search for names..">

    <table id="residentsTable">
        <thead>
            <tr>
                <th>Name</th>
                <th>Sex</th>
                <th>Citizenship</th>
                <th>Religion</th>
                <th>Civil Status</th>
                <th>Barangay</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include '../includes/connect.php';

            // Get the user's role from the session or a similar mechanism
            $role = $_SESSION['role'] ?? '';

            $sql = "SELECT * FROM residents";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>{$row['first_name']} {$row['middle_name']} {$row['last_name']} {$row['suffix']}</td>";
                    echo "<td>{$row['sex']}</td>";
                    echo "<td>{$row['citizenship']}</td>";
                    echo "<td>{$row['religion']}</td>";
                    echo "<td>{$row['civil_status']}</td>";
                    echo "<td>{$row['barangay']}</td>";
                    echo "<td class='action-btns'>";
                    echo "<a href='get_resident_info.php?id={$row['id']}' class='viewinfo-btn'><i class='fa fa-fw fa-eye'></i> View info</a>";
                    echo "<a href='generate_pdf.php?id={$row['id']}' class='view-btn'><i class='fa fa-fw fa-download'></i> Download ID</a>";
                        echo "<a href='edit_profiling.php?id={$row['id']}' class='edit-btn'><i class='fa fa-fw fa-edit'></i> Edit</a>";
                        // Conditionally show the edit and delete buttons based on the user's role
                        if ($role === 'admin' || ($role === 'captain' && isset($user['role']) && $user['role'] !== 'admin')) {
                          echo "<button class='delete-btn' onclick='deleteResident({$row['id']})'><i class='fa fa-fw fa-trash'></i> Delete</button>";
                      }                      

                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No residents found</td></tr>";
            }
            $conn->close();
            ?>
        </tbody>
    </table>
</main>
    <!-- Add Resident button -->
    <div style="text-align: center; margin-top: 126px;">
        <a href="add_resident.php?id=1">
            <button style="position: relative; top: -115px; padding: 10px 20px; border: none; background-color: #4CAF50; color: white; cursor: pointer;">Add Resident</button>
        </a>
    </div>

<script src="../js/jquery.js"></script>
<script src="../js/popper.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="./random.js"></script>
<script src="../js/blur.js"></script>
<script src='../js/324234723498.js'></script>
<?php if ($security_settings): ?><script src="../js/settings.js"></script><?php endif; ?>
  <!-- Footer -->
<footer style="text-align: center; margin-top: 52px; padding: 20px 0; background-color: #f8f9fa; font-size: 14px;">
    Copyright © Barangay Torres Mapandan 2024
</footer>
</body>
</html>