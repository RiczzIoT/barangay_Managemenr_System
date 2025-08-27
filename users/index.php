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

// Fetch users from the database based on the role
if ($role === 'admin') {
    $userQuery = $conn->query("SELECT id, name, email, role FROM users");
} elseif ($role === 'captain') {
    $userQuery = $conn->query("SELECT id, name, email, role FROM users WHERE role != 'admin'");
} elseif ($role === 'staff') {
    $userQuery = $conn->query("SELECT id, name, email, role FROM users WHERE role = 'staff'");
}
$users = $userQuery->fetch_all(MYSQLI_ASSOC);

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
  header("Location: ./dashboard.php?id=1");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>List</title>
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
  <style>
        main .edit-btn {
            padding: 8px 15px;
            background-color: #007bff;
            color: #fff;
            border: 1px solid #007bff;
            border-radius: 5px;
            text-decoration: none;
            text-align: center;
            display: inline-block;
            transition: background-color 0.3s;
        }

        main .edit-btn:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        main .view-btn {
            padding: 8px 15px;
            background-color: #28a745;
            color: #fff;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            text-align: center;
            display: inline-block;
            transition: background-color 0.3s;
            margin-left: 5px;
        }

        main .view-btn:hover {
            background-color: #218838;
        }

        main .delete-btn {
            padding: 8px 15px;
            background-color: #dc3545;
            color: #fff;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            text-align: center;
            display: inline-block;
            transition: background-color 0.3s;
            margin-left: 5px;
        }

        main .delete-btn:hover {
            background-color: #c82333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th,
        table td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }

        table th {
            background-color: #f8f9fa;
            color: #495057;
        }
        .add-user-btn {
    margin-top: 20px; /* Mag-adjust ng margin kung gaano kalayo sa table */
    text-align: right; /* I-align sa kanan */
}
        .add-btn {
    display: inline-block;
    padding: 8px 16px;
    background-color: #4CAF50;
    color: #fff;
    text-decoration: none;
    border-radius: 4px;
    transition: background-color 0.3s ease;
}

.add-btn:hover {
    background-color: #45a049;
    text-decoration: none;
}
    </style>
</head>
<body>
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
          <a>List</a>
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
        <h1>Users List</h1>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['name']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['role']) ?></td>
                <td>
                    <a href="view_user_info.php?id=<?= htmlspecialchars($user['id']) ?>" class="view-btn"><i class='fa fa-fw fa-eye'></i>View</a>
                    <?php if ($role === 'admin' || ($role === 'captain' && $user['role'] !== 'admin')): ?>
                    <a href="edit_user.php?id=<?= htmlspecialchars($user['id']) ?>" class="edit-btn"><i class='fa fa-fw fa-edit'></i>Edit</a>
                    <?php endif; ?>
                    <?php if ($role === 'admin' || ($role === 'captain' && $user['role'] !== 'admin')): ?>
                    <a href="delete_user.php?id=<?= htmlspecialchars($user['id']) ?>" class="delete-btn"><i class='fa fa-fw fa-trash'></i>Delete</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
            </tbody>
        </table>
        <?php if ($role === 'admin'): ?>
        <div class="add-user-btn">
            <a href="add_user.php?id=1" class="add-btn"><i class='fa fa-fw fa-check'></i>Add New User</a>
        </div>
        <?php endif; ?>
    </div>
</main>
<script src='../js/jquery.js'></script>
<script src='../js/popper.js'></script>
<script src='../js/bootstrap.min.js'></script>
<script src="../js/script.js"></script>
<?php if ($security_settings): ?><script src="../js/settings.js"></script><?php endif; ?>
      <!-- Footer -->
<footer style="text-align: center; margin-top: 535px; padding: 20px 0; background-color: #f8f9fa; font-size: 14px;">
    Copyright © Barangay Torres Mapandan 2024
</footer>
</body>
</html>
