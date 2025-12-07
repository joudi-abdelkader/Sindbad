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
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - Sindbad</title>
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  >
  <!-- Custom CSS -->
  <link rel="stylesheet" href="admin.css">
</head>
<body class="adminpanel">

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
  <div class="container-fluid " style="padding-top: 150px;">
    <div class="row mb-4">
      <div class="col-12">
        <div class="card management-card mb-3">
          <div class="card-body">
            <h2 class="card-title">User Management</h2>
            <a href="usermanagement.php" class="btn btn-light">View All Users</a>
          </div>
        </div>
      </div>
    </div>
    <div class="row mb-4">
      <div class="col-12">
        <div class="card management-card mb-3">
          <div class="card-body">
            <h2 class="card-title">Host Verification</h2>
            <a href="verifyhost.php" class="btn btn-light">View Pending Verifications</a>
          </div>
        </div>
      </div>
    </div>
    <div class="row mb-4">
      <div class="col-12">
        <div class="card management-card mb-3">
          <div class="card-body">
            <h2 class="card-title">Report & Issues</h2>
            <a href="reportmanagment.php" class="btn btn-light">Manage Reports</a>
          </div>
        </div>
      </div>
    </div>
    <div class="row mb-4">
      <div class="col-12">
        <div class="card management-card mb-3">
          <div class="card-body">
            <h2 class="card-title">Earning Management</h2>
            <a href="adminearning.php" class="btn btn-light">View Earnings</a>
          </div>
        </div>
      </div>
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