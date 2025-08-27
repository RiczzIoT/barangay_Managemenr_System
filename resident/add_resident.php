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
  <title>Dashboard</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content=""><link rel='stylesheet' href='../csz/bootstrap.css'>
<link rel='stylesheet' href='../csz/dataTables.bootstrap4.css'>
<link rel='stylesheet' href='../csz/font-awesome.css'><link rel="stylesheet" href="../csz/style.css">
<link rel="icon" type="image/png" href="../assets/<?= htmlspecialchars($favicon) ?>?v=<?= $cache_buster ?>">
<link rel="stylesheet" href="../csz/blur.css">
<style>
        /* Styling for the form */
        main {
            max-width: 1200px; /* Increased to accommodate two columns side-by-side */
            margin: auto;
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        h1 {
            text-align: center;
        }
        form {
            display: flex;
            gap: 20px;
            justify-content: space-between;
        }
        fieldset {
            width: 48%; /* Adjust the width to fit two fieldsets side-by-side */
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        legend {
            font-weight: bold;
        }
        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .form-row > div {
            flex: 1;
            min-width: 220px;
        }
        .form-row > div input,
        .form-row > div select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        .form-row > div label {
            display: block;
        }
        .form-actions {
            text-align: right;
            margin-top: 20px;
        }
        .form-actions button {
    top: 751px;
    left: 1300px;
    padding: 10px 160px;
    font-size: 16px;
    border: none;
    background-color: #007bff;
    color: white;
    cursor: pointer;
    border-radius: 5px;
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
          <a href="./index.php?id=1">Residents</a>
        </li>
        <li class="breadcrumb-item">
          <a>New Resident</a>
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
    <h1>RESIDENT INFORMATION</h1>
    <form id="residentForm" action="functions.php?id=1" method="post" enctype="multipart/form-data">
        <fieldset>
            <legend>Personal Information</legend>
            <div class="form-row">
                <div>
                    <label for="id_number">ID Number</label>
                    <input type="text" id="id_number" name="id_number" readonly>
                </div>
                <div>
                    <label for="profile_picture">Profile Picture</label>
                    <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
                </div>
            </div>
            <div class="form-row">
                <div>
                    <label for="first_name">First name*</label>
                    <input type="text" id="first_name" name="first_name" required>
                </div>
                <div>
                    <label for="middle_name">Middle name</label>
                    <input type="text" id="middle_name" name="middle_name">
                </div>
                <div>
                    <label for="last_name">Last name*</label>
                    <input type="text" id="last_name" name="last_name" required>
                </div>
                <div>
                    <label for="suffix">Suffix</label>
                    <select id="suffix" name="suffix">
                        <option value=""></option>
                        <option value="Jr.">Jr.</option>
                        <option value="Sr.">Sr.</option>
                        <option value="II">II</option>
                        <option value="III">III</option>
                        <option value="Esq">Esq</option>
                        <option value="M.D.">M.D.</option>
                        <option value="Engr.">Engr.</option>
                        <option value="CPA">CPA</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div>
                    <label for="sex">Sex*</label>
                    <select id="sex" name="sex" required>
                        <option value=""></option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
                <div>
                    <label for="birthplace">Birth Place*</label>
                    <input type="text" id="birthplace" name="birthplace" required>
                </div>
                <div>
                    <label for="birthdate">Birthdate*</label>
                    <input type="date" id="birthdate" name="birthdate" required>
                </div>
                <div>
                    <label for="age">Age*</label>
                    <input type="number" id="age" name="age" required>
                </div>
            </div>
            <div class="form-row">
                <div>
                    <label for="civil_status">Civil Status*</label>
                    <select id="civil_status" name="civil_status" required>
                        <option value="Single"></option>
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Widowed">Widowed</option>
                        <option value="Divorced">Divorced</option>
                    </select>
                </div>
                <div>
                    <label for="contact_type">Contact Type</label>
                    <select id="contact_type" name="contact_type">
                        <option value=""></option>
                        <option value="Home">Home</option>
                        <option value="Work">Work</option>
                        <option value="Mobile">Mobile</option>
                        <option value="Fax">Fax</option>
                        <option value="etc">etc</option>
                    </select>
                </div>
                <div>
                    <label for="barangay">Barangay*</label>
                    <input type="text" id="barangay" name="barangay" required>
                </div>
                <div>
                    <label for="contact">Contact*</label>
                    <input type="text" id="contact" name="contact" required>
                </div>
            </div>
            
            <div class="form-row">
                <div>
                    <label for="height">Height (optional)</label>
                    <input type="text" id="height" name="height">
                </div>
                <div>
                    <label for="weight">Weight (optional)</label>
                    <input type="text" id="weight" name="weight">
                </div>
                <div>
                    <label for="citizenship">Citizenship*</label>
                    <input type="text" id="citizenship" name="citizenship" required>
                </div>
                <div>
                    <label for="religion">Religion*</label>
                    <input type="text" id="religion" name="religion" required>
                </div>
            </div>
            <div class="form-row">
                <div>
                    <label for="occupation_status">Occupation Status</label>
                    <input type="text" id="occupation_status" name="occupation_status">
                </div>
                <div>
                    <label for="occupation">Occupation</label>
                    <input type="text" id="occupation" name="occupation">
                </div>
                <div>
                    <label for="mothers_name">Mother Name</label>
                    <input type="text" id="mothers_name" name="mothers_name">
                </div>
                <div>
                    <label for="fathers_name">Father Name</label>
                    <input type="text" id="fathers_name" name="fathers_name">
                </div>
            </div>
        </fieldset>
        
        <fieldset>
            <legend>Resident Address</legend>
            <div class="form-row">
                <div>
                    <label for="unit_room_floor">Unit-Room-Floor</label>
                    <input type="text" id="unit_room_floor" name="unit_room_floor">
                </div>
                <div>
                    <label for="building_name">Building Name</label>
                    <input type="text" id="building_name" name="building_name">
                </div>
                <div>
                    <label for="lot">Lot</label>
                    <input type="text" id="lot" name="lot">
                </div>
                <div>
                    <label for="block">Block</label>
                    <input type="text" id="block" name="block">
                </div>
            </div>
            <div class="form-row">
                <div>
                    <label for="phase">Phase</label>
                    <input type="text" id="phase" name="phase">
                </div>
                <div>
                    <label for="house_number">House Number*</label>
                    <input type="text" id="house_number" name="house_number" required>
                </div>
                <div>
                    <label for="street">Street</label>
                    <input type="text" id="street" name="street">
                </div>
                <div>
                    <label for="subdivision">Subdivision</label>
                    <input type="text" id="subdivision" name="subdivision">
                </div>
            </div>
            <div class="form-row">
                <div>
                    <label for="zone_no">Zone No.*</label>
                    <input type="text" id="zone_no" name="zone_no" required>
                </div>
                <div>
                    <label for="address_type">Address Type*</label>
                    <select id="address_type" name="address_type" required>
                       <option value=""></option>
                        <option value="Permanent">Permanent</option>
                        <option value="Present">Present</option>
                        <option value="Birth Place">Birth Place</option>
                    </select>
                </div>
            </div>
        </fieldset>
    </form>
    <div class="form-actions">
        <button type="submit" form="residentForm" name="insert">Insert</button>
    </div>
</main>
<script src='../js/jquery.js'></script>
<script src='../js/popper.js'></script>
<script src='../js/bootstrap.min.js'></script>
<script src="../js/script.js"></script>
<script src="../js/blur.js"></script>
<script src='../js/324234723498.js'></script>
<?php if ($security_settings): ?><script src="../js/settings.js"></script><?php endif; ?>
<script>
    // Function to generate unique ID number
    function generateIDNumber() {
        return 'TORRES-' + Math.random().toString(36).substr(2, 9).toUpperCase();
    }

    // Assign the generated ID number to the id_number input field
    document.getElementById('id_number').value = generateIDNumber();
</script>
  <!-- Footer -->
  <footer style="text-align: center; margin-top: 50px; padding: 20px 0; background-color: #f8f9fa; font-size: 14px;">
    Copyright © Barangay Torres Mapandan 2024
</footer>
</body>
</html>
