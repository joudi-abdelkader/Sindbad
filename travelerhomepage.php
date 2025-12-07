<?php
include "configuration.php";
session_start();
mysqli_query($con, "
  UPDATE stay_requests
    SET request_status = 'cancelled'
  WHERE request_status = 'pending'
    AND payment_deadline < NOW()
");

if (empty($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
if ($_SESSION['role'] !== 'traveler') {
    header('Location: homepage.php');
    exit();
  }  
  include 'blocktraveler.php';
  
  $user_id = $_SESSION['id'];
  $now = date('Y-m-d');

$sql = "SELECT tr.picture from traveler_info AS tr where tr.user_id ='$user_id'";
$res = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traveler Home - Sindbad</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <link rel="stylesheet" href="traveler.css">
</head>

<body class="traveler-home d-flex flex-column min-vh-100">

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
                        <a class="nav-link" href="travelerhomepage.php">🏠 Home</a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link" href="searchhost.php">🔍 Search Hosts</a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link" href="mytrip.php">✈️ My Trips</a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link" href="payandstay.php">💰 Payments & Stay Confirmation</a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link"  href="logout.php">🚪 Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid" style="padding-top: 150px;">
        <!-- Hero Section -->
        <div class="row align-items-center mb-4">
            <div class="col-md-6">
                <h1>Sindbad</h1>
                <h2>Travel. Connect. Experience.</h2>
                <p style="font-size: 20px;">Find trusted local hosts, explore new cultures, and make unforgettable memories.</p>
                <?php
                 if ($res && mysqli_num_rows($res) > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
                
                $picPath  = htmlspecialchars($row['picture']);
                
            
                ?>
                <a href="searchhost.php" class="btn btn-primary">Find a Host</a>
            </div>
            
           
            <div class="col-md-6">
                <img src="<?php echo"$picPath"?>" alt="Host Image" class="img-fluid rounded" style="max-width: 100px; border-radius: 70px;">
                
            </div>
            <?php
        }
    }?>
        </div>

        <!-- About Us Section -->

        <div class="card mb-4" style="background-color: rgba(255, 255, 255, 0.1);">
            <div class="row g-0">
                <div class="col-md-5">
                    <img src="img/homepage.jfif" alt="About Us" class="img-fluid" style="max-width: 360px; border-radius: 10px;">
                </div>
                <div class="col-md-6">
                    <div class="card-body">
                        <h1 style="color: #eee;">About Us</h1>
                        <p style="color:#eee; font-size: 20px;">
                        Sindbad connects you with local hosts who turn every trip into a cultural journey.</p> 
                        <p style="color:#eee; font-size: 20px;">Whether you're looking to explore hidden gems, enjoy authentic hospitality, or just have real conversations, our platform helps you experience destinations like a local.</p>
                        <p style="color:#eee; font-size: 20px;"> With verified hosts, optional room stays, and a secure payment system, we make your travels more personal, safe, and unforgettable.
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
                        <h3>🌍 Authentic Culture Exchange</h3><br><br>
                        <p>Stay with locals and experience real hospitality</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h3>💳 Secure Payments</h3><br><br>
                        <p>Our escrow system ensures a safe and fair transaction.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h3>🏠 Verified Hosts</h3><br><br>
                        <p>All hosts are verified for your security and comfort.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Footer -->
    <?php include('secondfooter.php'); ?>

    <!-- Bootstrap JS -->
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