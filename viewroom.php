<?php
include "configuration.php";
session_start();

if (empty($_SESSION['id']) || $_SESSION['role'] !== 'traveler') {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['host_id'])) {
    echo 'No host selected.';
    exit();
}
include 'blocktraveler.php';
$host_id = (int) $_GET['host_id'];

$sqlHost = "
  SELECT u.full_name
    FROM host_info AS hi
    JOIN users      AS u ON hi.user_id = u.user_id
   WHERE hi.user_id = '$host_id'
   LIMIT 1
";
$resHost = mysqli_query($con, $sqlHost);
if (!$resHost || mysqli_num_rows($resHost) === 0) {
    echo 'Host not found.';
    exit();
}
$hostRow = mysqli_fetch_assoc($resHost);
$hostName = htmlspecialchars($hostRow['full_name']);

$sqlRooms = "
  SELECT
    room_id,
    room_images,
    room_description,
    room_price_pernight,
    max_guests
  FROM rooms
  WHERE host_id = '$host_id'
";
$resRooms = mysqli_query($con, $sqlRooms);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rooms by <?= $hostName ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="traveler.css">
</head>
<body class="search-host-page d-flex flex-column min-vh-100">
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
  <div class="container-fluid" style="padding-top: 150px;">
    <h1 class="text-center mb-4">Rooms Offered by <?= $hostName ?></h1>

    <?php if ($resRooms && mysqli_num_rows($resRooms) > 0) { ?>
      <div class="row g-4">
      <?php while ($room = mysqli_fetch_assoc($resRooms)) {
        $roomId    = (int)$room['room_id'];
        $img       = htmlspecialchars($room['room_images']);
        $desc      = htmlspecialchars($room['room_description']);
        $price     = htmlspecialchars($room['room_price_pernight']);
        $maxGuests = (int)$room['max_guests'];
      ?>
        <div class="col-md-12">
          <div class="card mb-4 shadow-sm">
            <div class="row g-0">
              <div class="col-md-4">
                <img
                  src="<?= $img ?>"
                  class="img-fluid rounded-start"
                  alt="Room Image"
                  style="height: 100%; object-fit: cover;"
                >
              </div>
              <div class="col-md-8"   >
                <div class="card-body">
                  <h5 class="card-title">Room #<?= $roomId ?></h5>
                  <p class="card-text"><strong>Description:</strong> <?= $desc ?></p>
                  <p class="card-text"><strong>Price per Night:</strong> $<?= $price ?></p>
                  <p class="card-text"><strong>Max Guests:</strong> <?= $maxGuests ?></p>
                  <a
                    href="requeststay.php?host_id=<?= $host_id ?>&room_id=<?= $roomId ?>"
                    class="btn btn-light btn-sm"
                  >
                    Request a Stay 
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
      </div>
    <?php } else { ?>
      <p class="text-center">No rooms available.</p>
    <?php } ?>

    <div class="text-center mt-4">
      <a href="travelersearchhost.php?host_id=<?= $host_id ?>" class="btn btn-primary">
         Back to Profile
      </a>
    </div>
  </div>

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
