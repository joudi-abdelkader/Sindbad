<?php
session_start();
include 'configuration.php';


if (empty($_SESSION['id'])) {
  header('Location: login.php');
  exit();
}
if ($_SESSION['role'] !== 'host') {
    header('Location: homepage.php');
    exit();

  } 
  include 'blocktraveler.php';    
$user_id = $_SESSION['id'];
$sql = "SELECT is_verified 
          FROM host_info 
         WHERE user_id = '$user_id'
         LIMIT 1";
$res = mysqli_query($con, $sql);

if ($res && $row = mysqli_fetch_assoc($res)) {
  if (! (int)$row['is_verified']) {
    header('Location: waiting.php');
         
    exit();
  }
} else {
  header('Location: hosthomepage.php');
  exit();
}

$user_id = $_SESSION['id'];

$sql = "SELECT hi.picture from host_info AS hi where hi.user_id ='$user_id'";
$res = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Host Home - Sindbad</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
   
    <!-- Custom CSS -->
    <link rel="stylesheet" href="host.css">
</head>

<body class="hosthome">

     <!-- Navbar -->
     <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #092F4E;">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <!-- Replace with your actual logo image path -->
                <img src="img/092F4E.png" alt="Sindbad Logo" style="max-width: 100px;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#hostNavbar" aria-controls="hostNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="hostNavbar">
                <!-- ms-auto pushes the nav links to the right -->
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item mx-2">
                        <a class="nav-link" href="hosthomepage.php">🏠 Home</a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link" href="hostprofile.php">👤 Profile</a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link" href="hostreservation.php">📋 Reservations</a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link" href="hostearnings.php">💰 Earnings</a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link" href="logout.php">🚪 Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content (Full Width) -->
    <div class="container-fluid" style="padding-top: 150px;">

        <!-- Hero Section -->
        <div class="row align-items-center mb-4">
            <div class="col-md-6">
                <h2>Welcome to the Host Dashboard</h2>
                <p style="font-size: 20px;">Manage your hosting preferences, review stay requests, and earn by hosting travelers.</p>
                <a href="hostprofile.php" class="btn btn-primary">Manage Hosting</a>
            </div>
            <div class="col-md-6">
                <?php
                 if ($res && mysqli_num_rows($res) > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
                
                $picPath  = htmlspecialchars($row['picture']);
                
            
                ?>
                <img src="<?= $picPath ?>" alt="Host Image" class="img-fluid rounded" style="max-width: 100px; border-radius: 70px;">
                <?php }
                }?>
            </div>
        </div>
        <!-- About Us Section -->
        
<div class="card mb-4" style="background-color: rgba(255, 255, 255, 0.1);">
        <div class="row g-0">
          <div class="col-md-5">
          <img src="img/hostwelcoming.png" alt="About Us" class="img-fluid" style="max-width: 360px; border-radius: 10px;">
          </div>
          <div class="col-md-6">
            <div class="card-body">
            <h1 style="color: #eee;">About Us</h1>
            <p style="color:#eee; font-size: 20px;">
              At Sindbad, we connect passionate local hosts with curious travelers from around the world.</p>
              <p style="color:#eee; font-size: 20px;"> 
              Whether you're offering a cultural tour, sharing your traditions, or opening your home, 
              we empower you to create authentic experiences and earn by doing what you love. </p>
              <p style="color:#eee; font-size: 20px;">
              Join our growing community of trusted hosts and help travelers see your city through your eyes.</p>
            </p>
              
            </div>
          </div>
        </div>
      </div>



        <!-- Feature Boxes -->
        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h3>📋 Stay Requests</h3><br><br>
                        <p>Review and accept stay requests from travelers.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h3>🏡 Hosting Preferences</h3><br><br>
                        <p>Set your availability, preferences, and room options.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h3>💰 Earnings</h3><br><br>
                        <p>Track your payments and withdraw your earnings.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include('footer.php'); ?>

    <!-- Bootstrap JS (Popper included) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- My Script -->
    <script>
        // Listen for window scroll events
        window.addEventListener('scroll', function() {
            // Only apply on small screens (Bootstrap's "lg" breakpoint is 992px)
            if (window.innerWidth < 992) {
                // Check if the navbar is currently expanded
                var navCollapse = document.getElementById('hostNavbar');
                if (navCollapse.classList.contains('show')) {
                    // Trigger a click on the navbar toggler to close the menu
                    var toggler = document.querySelector('.navbar-toggler');
                    toggler.click();
                }
            }
        });
    </script>
</body>

</html>