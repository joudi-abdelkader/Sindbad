<?php
include "configuration.php";
session_start();
if (empty($_SESSION['id'])) {
  header('Location: login.php');
  exit();
}
include 'blocktraveler.php';
$host_id = (int)$_SESSION['id'];
if (isset($_POST['submit'])){
  mysqli_query($con, "
    UPDATE payments AS p
    JOIN stay_requests AS sr
      ON p.request_id = sr.request_id
    SET p.is_withdrawn = 1
    WHERE sr.host_id= $host_id
      AND p.is_paid= 1
      AND p.refund_requested = 0
      AND p.is_withdrawn = 0
      AND sr.request_status = 'confirmed'
  ") or die(mysqli_error($con));
  header('Location: hostearnings.php');
  exit();
}
$sql = "
  SELECT IFNULL(SUM(p.amount - p.platform_fee),0) AS total_balance
    FROM payments AS p
    JOIN stay_requests AS sr
      ON p.request_id = sr.request_id
   WHERE sr.host_id= $host_id
     AND p.is_paid = 1
     AND p.refund_requested = 0
     AND p.is_withdrawn = 0
     AND sr.request_status = 'confirmed'
";
$res = mysqli_query($con, $sql) or die(mysqli_error($con));
$row = mysqli_fetch_assoc($res);
$totalBalance = number_format($row['total_balance'], 2);
$sql1 = "
  SELECT
    u.full_name ,
    sr.arrival_date,
    sr.leaving_date,
    (p.amount - p.platform_fee) AS amount,
    p.is_paid,
    sr.request_status,
     p.is_withdrawn
  FROM payments AS p
  JOIN stay_requests AS sr
    ON p.request_id = sr.request_id
  JOIN users AS u
    ON sr.traveler_id = u.user_id
  WHERE sr.host_id = $host_id
    AND p.is_paid = 1
    AND p.refund_requested = 0
  ORDER BY p.payment_timestamp DESC
";
$res1 = mysqli_query($con, $sql1) or die(mysqli_error($con));

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Host Earnings</title>
  <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
    rel="stylesheet"
  >
  <link rel="stylesheet" href="host.css">
</head>
<body class="hostearning">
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
  
  <div class="earnings-container" style="padding-top: 150px;">
    <h1>Host Earnings</h1>
    
    <!-- Total Balance Card -->
     
    <div class="card earnings-card mb-3">
      <div class="card-body text-center">
        <h2>Total Balance</h2>
        <h3>$<?php echo "$totalBalance";?></h3>
        <form method="post">
        <button class="btn btn-success" name="submit" type="submit">Withdraw Funds</button>
        </form>
      </div>
    </div>
    <?php
      if ($res1 && mysqli_num_rows($res1) > 0) {
                while ($data = mysqli_fetch_assoc($res1)) {
                   
                ?>

    <!-- First Traveler Earnings -->
    <div class="card earnings-card mb-3 p-3">
      <div class="row align-items-center">
        <div class="col-md-8">
          <p><strong>Traveler: </strong><?= htmlspecialchars($data['full_name']) ?></p>
          <p>Arrival Date: <?= date('F j, Y', strtotime($data['arrival_date'])) ?></p>
          <p>Leaving Date: <?= date('F j, Y', strtotime($data['leaving_date'])) ?></p>
          <p>Amount Earned: <?= htmlspecialchars($data['amount']) ?> </p>
        </div>
        <div class="col-md-4 text-md-end text-center">
          <?php 
          if ($data['is_paid']==1 && $data['request_status']=='confirmed' && $data['is_withdrawn']==0){
            ?>
          <strong>Status:</strong> Paid
          
          <?php }
          elseif($data['is_paid']==1 && $data['request_status']=='confirmed'&& $data['is_withdrawn']==1){
          ?>
          <strong>Status:</strong> Received
          
          <?php
          }
          else{
          ?>
          <strong>Status:</strong> On_hold
          <?php 
          }?>
        </div>

      </div>
    </div>

    
    <?php
    }
  }
    ?>

    <!-- Back to Home Page Button -->
    <div class="text-center mt-4">
      <a href="Hosthomepage.php" class="btn btn-primary">Back to home page</a>
    </div>
  </div>

  <!-- Bootstrap JS (Popper included) -->
  <script 
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
  </script>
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
