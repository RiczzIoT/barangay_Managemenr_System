<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ./index.php");
    exit();
}

include './includes/connect.php';

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role']; // Get the role from the session

// Check if `id` is set and valid
$page_id = isset($_GET['id']) ? $_GET['id'] : null;

if ($page_id === null || !is_numeric($page_id) || $page_id < 1) {
    // Show 404 error
    http_response_code(404);
    include('./404.php'); // Assuming you have a 404.php file for error page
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

// Count users
$user_count_result = $conn->query("SELECT COUNT(*) as user_count FROM users");
$user_count_row = $user_count_result->fetch_assoc();
$user_count = $user_count_row['user_count'];

// Count residents
$residents_count_result = $conn->query("SELECT COUNT(*) as residents_count FROM residents");
$residents_count_row = $residents_count_result->fetch_assoc();
$residents_count = $residents_count_row['residents_count'];

// Count senior citizens (60 years old and above)
$senior_count_result = $conn->query("SELECT COUNT(*) as senior_count FROM residents WHERE age >= 60");
$senior_count_row = $senior_count_result->fetch_assoc();
$senior_count = $senior_count_row['senior_count'];

// Fetch residents data for the bar chart
$age_groups = [];
for ($i = 0; $i <= 130; $i += 10) {
    $age_groups[] = $conn->query("SELECT COUNT(*) as count FROM residents WHERE age BETWEEN $i AND " . ($i + 9))->fetch_assoc()['count'];
}

// Fetch total residents count for the pie chart
$total_residents_result = $conn->query("SELECT COUNT(*) as total_residents FROM residents");
$total_residents_row = $total_residents_result->fetch_assoc();
$total_residents = $total_residents_row['total_residents'];

// Count infants (less than 1 year old)
$infants_count_result = $conn->query("SELECT COUNT(*) as infants_count FROM residents WHERE age < 1");
$infants_count_row = $infants_count_result->fetch_assoc();
$infants_count = $infants_count_row['infants_count'];

// Check user role
if ($role === 'admin' || $role === 'captain' || $role === 'staff') {
  // Continue to the dashboard
} else {
  // Redirect if the user role is not allowed
  header("Location: ./dashboard.php?id=1");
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
  <link rel='stylesheet' href='./csz/bootstrap.css'>
  <link rel='stylesheet' href='./csz/dataTables.bootstrap4.css'>
  <link rel='stylesheet' href='./csz/font-awesome.css'>
  <link rel="stylesheet" href="./csz/style.css">
  <link rel="stylesheet" href="./csz/blur.css">
  <link rel="icon" type="image/png" href="./assets/<?= htmlspecialchars($favicon) ?>?v=<?= $cache_buster ?>">
  <link rel="stylesheet" href="./csz/fullcalendar.min.css" />
  <script src="./js/chart.js"></script>
  <style>
    /* Add this style to increase the size of the chart */
canvas#ageChart {
    width: 100%; /* Adjust to the width you prefer */
    height: 400px; /* Adjust to the height you prefer */
    max-width: 1000px; /* Optional: Add a maximum width to ensure it doesn't become too wide */
    margin: 0 auto; /* Optional: Center align the chart */
}
#calendar {
  background-color: white;
      max-width: 800px;
      margin: 0;
    }
  </style>
</head>
<body>
<div id="blur-overlay"></div>
<!-- partial:index.partial.html -->
<body class="fixed-nav sticky-footer bg-dark" id="page-top">
  <!-- Navigation sa left side-->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top" id="mainNav">
    <a class="navbar-brand" href="./dashboard.php?id=1">
        <?php if ($logo): ?>
            <img src="./assets/<?= htmlspecialchars($logo) ?>" alt="Logo" style="height: 40px; width: auto; margin-right: 10px;">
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
          <a class="nav-link" href="dashboard.php?id=1">
            <i class="fa fa-fw fa-dashboard"></i>
            <span class="nav-link-text">Dashboard</span>
          </a>
        </li>
        <!--end-->

        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Residents">
          <a class="nav-link" href="./resident/index.php?id=1">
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
              <a href="./officials/index.php?id=1">View officials</a>
            </li>
            <li>
              <a href="./officials/add_officials.php?id=1">Add officials</a>
            </li>
            <li>
              <a href="./officials/list_officials.php?id=1">List</a>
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
              <a href="./certification/permit.php?id=1">Permit</a>
            </li>
            <li>
              <a href="./certification/clearance.php?id=1">Clearance</a>
            </li>
            <li>
              <a href="./certification/residency.php?id=1">Residency</a>
            </li>
            <li>
              <a href="./certification/indigency.php?id=1">Indigency</a>
            </li>
            <li>
              <a href="./certification/no_psa.php?id=1">No_psa</a>
            </li>
            <li>
              <a href="./certification/blotter.php?id=1">Blotter</a>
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
              <a href="./users/index.php?id=1">View users</a>
            </li>
            <?php if ($role === 'admin'): ?>
            <li>
              <a href="./users/users_logs.php?id=1">User Logs</a>
            </li>
            <?php endif; ?>
          </ul>
        </li>
        <!--end-->
        <!-- Settings - Only for Admin -->
        <?php if ($role === 'admin'): ?>
        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Settings">
          <a class="nav-link" href="./Settings/settings_main.php?id=1">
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
            <a class="btn btn-primary" href="./logout.php?id=1">Logout</a>
          </div>
        </div>
      </div>
    </div>
  <div class="content-wrapper">
  <div class="container-fluid custom-bg">
      <!---End--->

      <!-- Breadcrumbs-->
      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="dashboard.php?id=1">Dashboard</a>
        </li>
      </ol>
      <!--End--->

      <!--Users-->
      <div class="row">
        <div class="col-xl-3 col-sm-6 mb-3">
          <div class="card text-white bg-primary o-hidden h-100">
            <div class="card-body">
              <div class="card-body-icon">
                <i class="fa fa-fw fa-user-circle-o"></i>
              </div>
              <div class="mr-5">Users: <span id="user-count"><?= $user_count ?></span></div>
            </div>
            <a class="card-footer text-white clearfix small z-1" href="./users/index.php?id=1">
              <span class="float-left">View Details</span>
              <span class="float-right">
                <i class="fa fa-angle-right"></i>
              </span>
            </a>
          </div>
        </div>
        <!--End--->

      <!--Resident--->
        <div class="col-xl-3 col-sm-6 mb-3">
          <div class="card text-white bg-warning o-hidden h-100">
            <div class="card-body">
              <div class="card-body-icon">
                <i class="fa fa-fw fa-user"></i>
              </div>
              <div class="mr-5">Total Residents: <span id="residents-count"><?= $residents_count ?></span></div>
            </div>
            <a class="card-footer text-white clearfix small z-1" href="./resident/index.php?id=1">
              <span class="float-left">View Details</span>
              <span class="float-right">
                <i class="fa fa-angle-right"></i>
              </span>
            </a>
          </div>
        </div>
        <!--End--->
        <!-- Senior Citizen Card -->
    <div class="col-xl-3 col-sm-6 mb-3">
      <div class="card text-white bg-success o-hidden h-100">
        <div class="card-body">
          <div class="card-body-icon">
            <i class="fa fa-fw fa-user"></i>
          </div>
          <div class="mr-5">Senior Citizens: <?php echo $senior_count; ?></div>
        </div>
        <a class="card-footer text-white clearfix small z-1" href="#">
          <span class="float-left">View Details</span>
          <span class="float-right">
            <i class="fa fa-angle-right"></i>
          </span>
        </a>
      </div>
    </div>
    <!-- End of Senior Citizen Card -->
        <!--
        <div class="col-xl-3 col-sm-6 mb-3">
          <div class="card text-white bg-danger o-hidden h-100">
            <div class="card-body">
              <div class="card-body-icon">
              <i class="fa fa-venus-mars" aria-hidden="true"></i>
              </div>
              <div class="mr-5">Infants</div>
            </div>
            <a class="card-footer text-white clearfix small z-1" href="#">
              <span class="float-left">View Details</span>
              <span class="float-right">
                <i class="fa fa-angle-right"></i>
              </span>
            </a>
          </div>
        </div>
      </>
      -->
      
      <!-- Bar Chart -->
      <div class="row">
        <div class="col-xl-12 col-sm-12 mb-3">
          <div class="card o-hidden h-100">
            <div class="card-body">
            <canvas id="ageChart"></canvas>
            </div>
          </div>
        </div>
      </div>
      <!-- End Bar Chart -->
       <!-- Pie Chart -->
<div class="col-xl-6 col-sm-12 mb-3">
  <div class="card o-hidden h-100">
    <div class="card-body">
      <canvas id="nameChart"></canvas>
    </div>
  </div>
</div>
<!-- End Pie Chart -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
      <i class="fa fa-angle-up"></i>
    </a>
  </div>
<div id="calendar"></div>
<script src="./js/script.js"></script>
<script src='./js/jquery.js'></script>
<script src='./js/popper.js'></script>
<script src='./js/bootstrap.min.js'></script>
<script src="./js/moment.min.js"></script>
<script src="./js/fullcalendar.min.js"></script>
<script src="./js/blur.js"></script>
<script src='./js/324234723498.js'></script>
<script src='./js/zart.js'></script>
<script src='./js/calendar.js'></script>
<?php if ($security_settings): ?><script src="./js/settings.js"></script><?php endif; ?>
  <script>
    var ageGroups = <?php echo json_encode($age_groups); ?>;
    var totalResidents = <?php echo $total_residents; ?>;
    var infantsCount = <?php echo $infants_count; ?>;
  </script>
    <!-- Footer -->
    <footer style="text-align: center; margin-top: 50px; padding: 20px 0; background-color: #f8f9fa; font-size: 14px;">
    Copyright © Barangay Torres Mapandan 2024
</footer>
</body>
</html>
