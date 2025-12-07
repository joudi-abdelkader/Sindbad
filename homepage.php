<?php
include "configuration.php";
session_start();

if (empty($_SESSION['id'])) {
  header('Location: login.php');
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sindbad</title>
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet">
  <!-- Font Awesome (Optional) -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="style.css">
</head>

<body class="landing-page">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #092F4E;">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img src="img/092F4E.png" alt="Sindbad Logo" style="max-width: 100px;">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sindbadNavbar" aria-controls="sindbadNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="sindbadNavbar">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item mx-2">
            <a class="nav-link" href="homepage.php">Home</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link" href="travelerregistration.php">Continue as Traveler</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link" href="hostregistration.php">Continue as Host</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link" href="logout.php"> Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="container-fluid content-wrapper" style="padding-top: 200px;">
    <div class="row">
      <div class="col-12 text-center my-5">
        <h1>Welcome to our platform!</h1>
        <p class="lead">Travelers explore and connect. Hosts welcome and earn.</p>
      </div>
    </div>

    <div class="row justify-content-center mb-5">
      <div class="col-12 col-md-5 text-center mb-3">
        <a href="travelerregistration.php" class="btn btn-primary btn-lg w-75">Continue as a Traveler</a>
      </div>
      <div class="col-12 col-md-5 text-center">
        <a href="hostregistration.php" class="btn btn-primary btn-lg w-75">Continue as a Host</a>
      </div>
    </div>
  </div>


  <!-- Bootstrap JS (Popper included) -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
  </script>

  <!-- JavaScript to auto-close the navbar on scroll for small screens -->
  <script>
    window.addEventListener('scroll', function() {
      // Only on small screens (width less than 992px)
      if (window.innerWidth < 992) {
        var navCollapse = document.getElementById('sindbadNavbar');
        if (navCollapse.classList.contains('show')) {
          var toggler = document.querySelector('.navbar-toggler');
          toggler.click();
        }
      }
    });
  </script>
</body>

</html>