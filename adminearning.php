<?php
include "configuration.php";
session_start();

if (empty($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
if ($_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
  }
  if (isset($_POST['submit'])){
  mysqli_query($con, "
    UPDATE payments AS p
    JOIN stay_requests AS sr
      ON p.request_id = sr.request_id
    SET p.platform_withdrwan = 1
    WHERE
      p.is_paid= 1
      AND p.refund_requested = 0
      AND p.platform_withdrwan = 0
      AND sr.request_status = 'confirmed'
  ") or die(mysqli_error($con));
  header('Location: adminearning.php');
  exit();
}
  $sql = "
  SELECT IFNULL(SUM(p.platform_fee),0) AS total_balance
    FROM payments AS p
    JOIN stay_requests AS sr
      ON p.request_id = sr.request_id
   WHERE
     p.is_paid = 1
     AND p.refund_requested = 0
     AND sr.request_status = 'confirmed'
     AND p.platform_withdrwan = 0
     
";
$res = mysqli_query($con, $sql) or die(mysqli_error($con));
$row = mysqli_fetch_assoc($res);
$totalBalance = number_format($row['total_balance'], 2);
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Earnings - Sindbad Admin</title>
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  >
  <!-- Re-use your Host Verification CSS -->
  <link rel="stylesheet" href="admin.css">
</head>
<body class="host-verify">
    <!-- Navbar (like hosthomepage) -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #092F4E;">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img src="img/092F4E.png" alt="Sindbad Logo" style="max-width: 100px;">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar"
        aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="adminNavbar">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item mx-2">
            <a class="nav-link" href="usermanagement.php">👥User Management</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link" href="verifyhost.php">🛂Host Verification</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link" href="reportmanagment.php">🚨Reports & Issues</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link" href="adminearning.php">💰Earning Management</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link" href="logout.php">🚪Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="container request-container" style="padding-top: 150px;">
    <!-- Page Title -->
    <div class="card mb-4 header-card">
      <div class="card-body text-center">
        <h1>Admin Earnings</h1>
      </div>
    </div>

    <!-- Total Balance Card -->
    <div class="card mb-4 request-card">
      <div class="card-body text-center">
        <h2>Total Balance</h2>
        <h3><?= $totalBalance ?></h3>
        <form method="post">
        <button class="btn btn-success" type="submit" name="submit">Withdraw Funds</button>
        </form>
      </div>
    </div>

    <!-- Back to Admin Home -->
    <div class="text-center mt-4">
      <a href="adminhomepage.php" class="btn btn-back">Back to home page</a>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
  ></script>
   <script>
    document.addEventListener('DOMContentLoaded', function() {
      window.addEventListener('scroll', function() {
        if (window.innerWidth < 992) {
          var nav = document.getElementById('adminNavbar');
          if (nav.classList.contains('show')) {
            document.querySelector('.navbar-toggler').click();
          }
        }
      });
    });
  </script>
</body>
</html>
