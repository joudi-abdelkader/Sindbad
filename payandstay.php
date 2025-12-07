<?php
include "configuration.php";
session_start();

if (empty($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
include 'blocktraveler.php';
$travelerId = (int)$_SESSION['id'];
$sql = "
  SELECT
    r.request_id,
    r.arrival_date,
    r.leaving_date,
    r.request_status,
    r.payment_deadline,
    u.full_name     AS host_name,
    c.country_name,
    ci.city_name
  FROM stay_requests AS r

  JOIN host_info   AS h  ON r.host_id    = h.user_id
  JOIN users       AS u  ON h.user_id    = u.user_id
  LEFT JOIN countries AS c  ON h.country_id = c.country_id
  LEFT JOIN cities    AS ci ON h.city_id    = ci.city_id

  WHERE r.traveler_id    = $travelerId
    AND r.request_status IN ('pending','accepted')
  ORDER BY r.created_at DESC
";
$res = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Payments &amp; Stay – Sindbad</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="traveler.css" />
</head>

<body class="pay-stay-page d-flex flex-column min-vh-100">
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
    <main class="flex-grow-1" style="padding-top: 120px;">
        <div class="container py-5">

            
                <?php 
                 if ($res && mysqli_num_rows($res) > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
                ?>
                <div class="card pay-card mb-4 p-4">
                
                <?php 
                if ($row['request_status']=="pending"){
                    ?>
                <h4 class="card-title">Pay for stay in <?= htmlspecialchars($row['city_name'] . ', ' . $row['country_name']) ?></h4>
                <p class="card-text">You have only 24 hours to pay the request or it will be disappear.</p>
                <p class="card-text">The deadline is: <?= htmlspecialchars($row['payment_deadline'])?>.</p>
                <div class="mt-3">
                    <a
                        href="payment.php?request_id=<?= $row['request_id'] ?>"
                        class="btn btn-primary btn-sm float-start">
                        Pay Stay Request
                    </a>
                </div>


                <?php
                }
            elseif ($row['request_status']=="accepted"){

            
            ?>
            <h4 class="card-title">Confirm Your Stay <?= htmlspecialchars($row['city_name'] . ', ' . $row['country_name']) ?></h4>
            <p class="card-text">You can get your money back if the host doesn't show up.</p>
            <div class="mt-3">
                <a href="confirmstay.php?request_id=<?= $row['request_id'] ?>"  class="btn btn-primary btn-sm float-start">
                    Confirm Stay 
                </a>
            </div>
            <?php 
            }?>
                </div>
              
            
 <?php
                }
            }
                ?>
           
       
            <div class="text-center">
                <a href="travelerhomepage.php" class="btn btn-primary">
                    Back to home page
                </a>
            </div>
            
             

        </div>
    </main>



    <!-- Bootstrap JS Bundle -->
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