<?php
include "configuration.php";
session_start();


if (empty($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}


include 'blocktraveler.php';


$search     = '';
$gender     = '';
$language   = '';
$offer_room = '';

if (isset($_POST['submit'])) {
    $search     = mysqli_real_escape_string($con, $_POST['search']     ?? '');
    $gender     =            $_POST['gender']     ?? '';
    $language   =            $_POST['language']   ?? '';
    $offer_room =            $_POST['offer_room'] ?? '';
}


$sql = "
  SELECT 
    hi.host_id,
    u.full_name,
    hi.gender,
    c.country_name,
    ci.city_name,
    l1.language_name AS lang1,
    l2.language_name AS lang2,
    hi.offer_room,
    hi.picture
  FROM host_info AS hi
  JOIN users  AS u  ON hi.user_id  = u.user_id
  JOIN countries AS c   ON hi.country_id = c.country_id
  JOIN cities AS ci  ON hi.city_id  = ci.city_id
  LEFT JOIN languages AS l1 ON hi.first_language_id  = l1.language_id
  LEFT JOIN languages AS l2 ON hi.second_language_id = l2.language_id
  WHERE hi.is_verified = 1
  AND hi.is_blocked = 0 
";


if ($search !== '') {
    $sql .= " AND (c.country_name LIKE '%$search%' OR ci.city_name LIKE '%$search%')";
}
if ($gender !== '') {
    $sql .= " AND hi.gender = '$gender'";
}
if ($language !== '') {
    $sql .= " AND (hi.first_language_id = '$language' OR hi.second_language_id = '$language')";
}
if ($offer_room !== '') {
    $sql .= " AND hi.offer_room = $offer_room";
}


$sql .= " LIMIT 4";

$res = mysqli_query($con, $sql);
?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Search Hosts – Sindbad</title>

  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet" />

  <!-- Your custom styles -->
  <link rel="stylesheet" href="traveler.css" />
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
            <a class="nav-link" href="logout.php">🚪 Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>


  <!-- Main Content -->
  <div class="container-fluid" style="padding-top:150px;">
    <form method="post" class="mb-5">
      <h1 class="text-center mb-4">Find Your Perfect Host</h1>

      <!-- Search -->
      <div class="d-flex justify-content-center mb-4 search-bar">
        <div class="input-group w-50">
          <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Enter a country or a city"
            value="<?php echo htmlspecialchars($search); ?>" />
        </div>
      </div>

      <!-- Filters -->
      <div class="d-flex justify-content-center align-items-center mb-4 filter-group">
        <span class="me-3 fw-bold">Filters</span>

        <select name="gender" class="form-select me-2">

          <option selected disabled value="">Gender</option>
          <option value="male">Male</option>
          <option value="female">Female</option>
        </select>

        <select name="language" class="form-select me-2">
          <option value="" selected disabled>Language</option>
          <?php
          $sqllanguage = 'Select * from languages ';
          $result = mysqli_query($con, $sqllanguage);
          if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
              echo "<option value='{$row['language_id']}'>" . $row['language_name'] . "</option>";
            }
          }
          ?>
        </select>

        <select name="offer_room" class="form-select">
          <option value="" selected disabled>Rooms</option>
          <option value="1">Yes</option>
          <option value="0">No</option>
        </select>
      </div>

      <!-- Submit -->
      <div class="text-center" >
        <button type="submit" name="submit" class="btn btn-primary">Search</button>
      </div>
    </form>

    <!-- Host Cards -->
    <div class="row g-4" style="padding-bottom: 20px;">
      <?php
      if ($res && mysqli_num_rows($res) > 0) {
        while ($host = mysqli_fetch_assoc($res)) {
          $pic     = htmlspecialchars($host['picture']);
          $name    = htmlspecialchars($host['full_name']);
          $loc     = htmlspecialchars($host['city_name'] . ', ' . $host['country_name']);
          $langs   = htmlspecialchars($host['lang1'] . ', ' . $host['lang2']);
          $offers  = $host['offer_room'] ? 'Yes' : 'No';
          $hostId  = (int)$host['host_id'];
      ?>
          <div class="col-md-6">
            <div class="card search-card text-center p-4">
            <div class="host-img-placeholder mb-3">
              <img src="<?= $pic ?>"
                alt="Host Picture"
                class="rounded-circle mb-3"
                style="width:120px; height:120px; object-fit:cover;">
            </div>
              <h5 class="mb-2"><?= $name ?></h5>
              <p class="mb-1"><?= $loc ?></p>
              <p class="mb-3"><?= $langs ?></p>
              <p class="mb-3"><strong>Offers Room:</strong> <?= $offers ?></p>
              <a href="travelersearchhost.php?host_id=<?= $hostId ?>"
                class="btn btn-primary">
                View Profile
              </a>
            </div>
          </div>
      <?php
        }
      } else {
        echo '<p class="text-center">No hosts found.</p>';
      }
      ?>
    </div>
  </div>


  <!-- Footer -->
  <?php include('secondfooter.php'); ?>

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