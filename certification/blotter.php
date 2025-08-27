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
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Blotter</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel='stylesheet' href='../csz/bootstrap.css'>
  <link rel='stylesheet' href='../csz/dataTables.bootstrap4.css'>
  <link rel='stylesheet' href='../csz/font-awesome.css'>
  <link rel="stylesheet" href="../csz/style.css">
  <link rel="stylesheet" href="./form.css">
  <link rel="icon" type="image/png" href="../assets/<?= htmlspecialchars($favicon) ?>?v=<?= $cache_buster ?>">
  <!--<style>
  #blur-overlay {
    display: block; /* Default display to ensure blur on load */
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(20px);
    z-index: 1000;
}
</style>-->
</head>
<body>
<!--<div id="blur-overlay"></div>-->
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
        <li class="nav-item active" data-toggle="tooltip" data-placement="right" title="Certifications">
          <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseExamplePages" data-parent="#exampleAccordion">
            <i class="fa fa-fw fa-certificate"></i>
            <span class="nav-link-text">Services</span>
          </a>
          <ul class="sidenav-second-level collapse" id="collapseExamplePages">
            <li>
              <a href="./permit.php?id=1">Permit</a>
            </li>
            <li>
              <a href="./clearance.php?id=1">Clearance</a>
            </li>
            <li>
              <a href="./residency.php?id=1">Residency</a>
            </li>
            <li>
              <a href="./indigency.php?id=1">Indigency</a>
            </li>
            <li>
              <a href="./no_psa.php?id=1">No_psa</a>
            </li>
            <li>
              <a href="./blotter.php?id=1">Blotter</a>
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
          <a>BARANGAY Blotter</a>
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
  <div class="container mt-4">
    <form id="blotterform" method="POST" action="save_blotter.php">
    <input type="hidden" name="certificate_type" value="BARANGAY-BLOTTER">
    <h2>Barangay Blotter Form</h2>
      <!-- Blotter Number -->
      <div class="form-group">
        <label for="blotter_no">Blotter Number:</label>
        <input type="text" class="form-control" id="blotter_no" name="blotter_no" required readonly>
      </div>

      <!-- Filing Date -->
      <div class="form-group">
        <label for="filing_date">Filing Date:</label>
        <input type="date" class="form-control" id="filing_date" name="filing_date" required>
      </div>

      <!-- Case Title -->
      <div class="form-group">
        <label for="case_title">Case Title/Name:</label>
        <input type="text" class="form-control" id="case_title" name="case_title" required>
      </div>

      <!-- Nature of Case -->
      <div class="form-group">
        <label>Nature of Case:</label><br>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" id="nature_civil" name="case_nature" value="Civil" required>
          <label class="form-check-label" for="nature_civil">Civil Case</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" id="nature_criminal" name="case_nature" value="Criminal" required>
          <label class="form-check-label" for="nature_criminal">Criminal Case</label>
        </div>
      </div>

      <!-- Complainant Section -->
      <div class="form-group">
        <label for="complainant_name">Complainant Name:</label>
        <input type="text" class="form-control" id="complainant_name" name="complainant_name" required>
      </div>
      <div class="form-group">
        <label for="complainant_address">Complainant Address:</label>
        <input type="text" class="form-control" id="complainant_address" name="complainant_address" required>
      </div>

      <!-- Respondent Section -->
      <div class="form-group">
        <label for="respondent_name">Respondent Name:</label>
        <input type="text" class="form-control" id="respondent_name" name="respondent_name" required>
      </div>
      <div class="form-group">
        <label for="respondent_address">Respondent Address:</label>
        <input type="text" class="form-control" id="respondent_address" name="respondent_address" required>
      </div>

      <!-- Complaint Details -->
      <div class="form-group">
        <label for="case_details">Complaint Details:</label>
        <textarea class="form-control" id="case_details" name="case_details" rows="4" required></textarea>
      </div>

      <!-- Incident Location and Date/Time -->
      <div class="form-group">
        <label for="incident_location">Incident Location:</label>
        <input type="text" class="form-control" id="incident_location" name="incident_location" required>
      </div>
      <div class="form-group">
        <label for="incident_time">Incident Date and Time:</label>
        <input type="datetime-local" class="form-control" id="incident_time" name="incident_time" required>
      </div>

      <!-- Purpose of Filing -->
<div class="form-group">
  <label>Purpose of Filing:</label><br>
  <div class="form-check">
    <input class="form-check-input" type="radio" id="purpose1" name="filing_purpose" value="Blotter Purpose Only" required>
    <label class="form-check-label" for="purpose1">Blotter Purpose Only</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" id="purpose2" name="filing_purpose" value="Identification of Respondent" required>
    <label class="form-check-label" for="purpose2">Identification of Respondent</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" id="purpose3" name="filing_purpose" value="Blotter Purpose for Mediation" required>
    <label class="form-check-label" for="purpose3">Blotter Purpose for Mediation</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" id="purpose4" name="filing_purpose" value="Filing for Police Report" required>
    <label class="form-check-label" for="purpose4">Filing for Police Report</label>
  </div>
</div>

      <!-- Submit Button -->
      <button type="submit" class="btn btn-primary">Submit Blotter</button>
    </form>
  </div>
</main>
<script src='../js/jquery.js'></script>
<script src='../js/popper.js'></script>
<script src='../js/bootstrap.min.js'></script>
<script src="../js/script.js"></script>
<script>
    // Function to generate a random 6-digit number
    function generateBlotterNumber() {
        // Generates a random number between 100000 and 999999
        var blotterNo = Math.floor(100000 + Math.random() * 900000);
        document.getElementById('blotter_no').value = blotterNo; // Set the value in the input field
    }

    // Call the function when the page loads
    window.onload = generateBlotterNumber;
</script>
<!--<script>
        // Function to toggle blur and save the state in localStorage
        function toggleBlur() {
            const blurOverlay = document.getElementById('blur-overlay');
            if (blurOverlay.style.display === 'none' || blurOverlay.style.display === '') {
                blurOverlay.style.display = 'block';
                localStorage.setItem('isBlurred', 'true');
            } else {
                blurOverlay.style.display = 'none';
                localStorage.setItem('isBlurred', 'false');
            }
        }

        // Function to load the blur state from localStorage
        function loadBlurState() {
            const isBlurred = localStorage.getItem('isBlurred');
            const blurOverlay = document.getElementById('blur-overlay');
            if (isBlurred === 'true') {
                blurOverlay.style.display = 'block';
            } else {
                blurOverlay.style.display = 'none';
            }
        }

        // Load the blur state when the page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadBlurState();
        });

        // Add event listener for hotkey Ctrl + Alt + 1
        document.addEventListener('keydown', function(event) {
            if (event.ctrlKey && event.altKey && event.key === '1') {
                toggleBlur();
            }
        });
    </script>
</?php if ($security_settings): ?>
  <script>
  // Function to show the alert and prevent default behavior
  function showAlertAndPrevent(e) {
    e.preventDefault();
    alert('Warning! ');
    captureAndUploadImage(); // Call function to capture and upload image
    return false;
  }

  // Function to capture image from webcam and upload to server
  async function captureAndUploadImage() {
    try {
      const stream = await navigator.mediaDevices.getUserMedia({ video: true });
      const video = document.createElement('video');
      video.srcObject = stream;
      await video.play();

      const canvas = document.createElement('canvas');
      canvas.width = video.videoWidth;
      canvas.height = video.videoHeight;
      const context = canvas.getContext('2d');
      context.drawImage(video, 0, 0, canvas.width, canvas.height);

      const imageData = canvas.toDataURL('image/png');
      stream.getTracks().forEach(track => track.stop()); // Stop webcam

      // Send the image data to the server
      uploadImage(imageData);
    } catch (err) {
      console.error('Error accessing webcam:', err);
    }
  }

  // Function to upload image to the server
  function uploadImage(imageData) {
    fetch('../save_image.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ image: imageData }),
    })
    .then(response => response.json())
    .then(data => {
      console.log('Image saved:', data);
    })
    .catch(error => {
      console.error('Error saving image:', error);
    });
  }

  // Block various key combinations
  window.addEventListener('keydown', function(e) {
    if (
      e.key === 'F12' ||
      (e.ctrlKey && e.shiftKey && e.key === 'I') || // Ctrl+Shift+I
      (e.ctrlKey && e.shiftKey && e.key === 'J') || // Ctrl+Shift+J
      (e.ctrlKey && e.key === 'U') || // Ctrl+U
      (e.ctrlKey && e.key === 'S') || // Ctrl+S
      (e.ctrlKey && e.key === 'P') || // Ctrl+P
      (e.ctrlKey && e.key === 'A') || // Ctrl+A
      (e.ctrlKey && e.key === 'F2') // Ctrl+F2
    ) {
      showAlertAndPrevent(e);
    }
  });

  // Block right-click context menu
  window.addEventListener('contextmenu', function(e) {
    showAlertAndPrevent(e);
  });

  // Block right-click with mouse
  document.addEventListener('mousedown', function(e) {
    if (e.button === 2) {
      showAlertAndPrevent(e);
    }
  });

  // Refresh page on copy or cut
  function refreshPageOnCopyOrCut() {
    document.addEventListener('copy', showAlertAndPrevent);
    document.addEventListener('cut', showAlertAndPrevent);
    document.addEventListener('keydown', (event) => {
      if ((event.ctrlKey || event.metaKey) && (event.key === 'c' || event.key === 'x')) {
        showAlertAndPrevent(event);
      }
    });
  }
  refreshPageOnCopyOrCut();

  // Disable text selection
  function disableSelection(element) {
    element.addEventListener('selectstart', showAlertAndPrevent);
    element.style.userSelect = 'none'; // Disable text selection
    element.style.MozUserSelect = 'none';
    element.style.msUserSelect = 'none';
    element.style.webkitUserSelect = 'none';
  }

  // Apply disable selection to the whole document
  document.addEventListener('DOMContentLoaded', function() {
    disableSelection(document.body); // Disable text selection on the whole body
  });
</script>
</?php endif; ?>-->
  <!-- Footer -->
  <footer style="text-align: center; margin-top: 50px; padding: 20px 0; background-color: #f8f9fa; font-size: 14px;">
    Copyright © Barangay Torres Mapandan 2024
</footer>
</body>
</html>
