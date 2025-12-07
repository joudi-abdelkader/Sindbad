<?php

include "configuration.php";
session_start();


if (empty($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
$user_id =(int)$_SESSION['id'];

if (isset($_GET['host_id']) && is_numeric($_GET['host_id'])) {
    $host_id = (int)$_GET['host_id'];
} else {
    $q = mysqli_query($con,"
  SELECT host_id
    FROM host_info
   WHERE user_id = $user_id
   LIMIT 1
");
$host_id = (int)mysqli_fetch_assoc($q)['host_id'];
}
include 'blocktraveler.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_room'])) {
    $room_id = (int)$_POST['delete_room'];

    mysqli_query($con,
      "DELETE FROM rooms 
        WHERE room_id = '$room_id' 
          AND host_id = '$host_id'"
    );

    $cntRes = mysqli_query($con,
      "SELECT COUNT(*) AS cnt 
         FROM rooms 
        WHERE host_id = '$host_id'"
    );
    $cnt = (int)mysqli_fetch_assoc($cntRes)['cnt'];
    if ($cnt === 0) {
        mysqli_query($con,
          "UPDATE host_info
              SET offer_room = 0
            WHERE host_id = '$host_id'"
        );
    }

    // reload to show updated list
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}


$sql = "
  SELECT 
    room_id,
    room_images,
    room_description,
    room_price_pernight,
    max_guests
  FROM rooms
  WHERE host_id = '$host_id'
";
$res = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Rooms - Sindbad Host</title>
  <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
    rel="stylesheet"
  >
  <link rel="stylesheet" href="host.css">
</head>
<body class="hostprofile">

  <!-- Navbar (same as hostprofile) -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #092F4E;">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img src="img/092F4E.png" alt="Sindbad Logo" style="max-width:100px;">
      </a>
      <button 
        class="navbar-toggler" 
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#hostNavbar" 
        aria-controls="hostNavbar" 
        aria-expanded="false" 
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="hostNavbar">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item mx-2"><a class="nav-link" href="hosthomepage.php">🏠 Home</a></li>
          <li class="nav-item mx-2"><a class="nav-link" href="hostprofile.php">👤 Profile</a></li>
          <li class="nav-item mx-2"><a class="nav-link" href="hostreservation.php">📋 Reservations</a></li>
          <li class="nav-item mx-2"><a class="nav-link" href="hostearnings.php">💰 Earnings</a></li>
          <li class="nav-item mx-2"><a class="nav-link" href="logout.php">🚪 Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container-fluid" style="padding-top: 150px;">
    <h2 class="mb-4 text-center">Your Rooms</h2>

    <?php
    if ($res && mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_assoc($res)) {
           
            $roomId     = (int)$row['room_id'];
            $imgPath    = htmlspecialchars($row['room_images']);
            $desc       = htmlspecialchars($row['room_description']);
            $price      = htmlspecialchars($row['room_price_pernight']);
            $maxGuests  = (int)$row['max_guests'];
    ?>
      <div class="card mb-4">
        <div class="row g-0">
          <div class="col-md-4">
            <img 
              src="<?= $imgPath ?>" 
              class="img-fluid rounded-start" 
              alt="Room Image">
          </div>
          <div class="col-md-8">
            <div class="card-body">
              <h5 class="card-title">Room #<?= $roomId ?></h5>
              <p class="card-text"><strong>Description:</strong> <?= $desc ?></p>
              <p class="card-text"><strong>Price per Night:</strong> $<?= $price ?></p>
              <p class="card-text"><strong>Max Guests:</strong> <?= $maxGuests ?></p>
              <form method="post" class="d-inline">
                <input type="hidden" name="delete_room" value="<?= $roomId ?>">
                <button 
                  type="submit" 
                  class="btn btn-sm btn-danger">
                  Delete
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    <?php
        }
    } else {
        echo "<p class='text-center'>You haven't added any rooms yet.</p>";
    }
    ?>

    <div class="text-center mt-4">
      <a href="addroom.php?host_id=<?= $host_id ?>" class="btn btn-success">
  Add New Room
</a>
    </div>
  </div>

  <script 
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
  ></script>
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
