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
$hostId = (int)$_GET['host_id'];
$user_id = $_SESSION['id'];
$sql = "
  SELECT 
    hi.host_id,
    u.full_name,
    c.country_name,
    ci.city_name,
    hi.picture,
    hi.description,
    hi.offer_room,
    hi.tour_price_perday,
    hi.whatsapp_link,
    la1.language_name AS first_language,
    la2.language_name AS second_language
  FROM host_info AS hi
  JOIN users      AS u   ON hi.user_id  = u.user_id
  LEFT JOIN countries  AS c   ON hi.country_id  = c.country_id
  LEFT JOIN cities     AS ci  ON hi.city_id = ci.city_id
  LEFT JOIN languages  AS la1 ON hi.first_language_id  = la1.language_id
  LEFT JOIN languages  AS la2 ON hi.second_language_id = la2.language_id
  WHERE hi.host_id = '$hostId'
";
$res = mysqli_query($con, $sql);

if (isset($_POST['submit_review'])) {
    $comment     = mysqli_real_escape_string($con, $_POST['review_message']);
    $q = mysqli_query(
        $con,
        "SELECT user_id
           FROM host_info
          WHERE host_id = $hostId
          LIMIT 1"
      );
      $hostUserId = mysqli_fetch_assoc($q)['user_id'];
    $sql1= "INSERT INTO reviews (host_id, traveler_id, comment) values ('$hostUserId', '$user_id', '$comment') ";
    mysqli_query($con, $sql1);
    header("Location: travelersearchhost.php?host_id=$hostId");
    exit();
}
$q1 = mysqli_query(
    $con,
    "SELECT user_id
       FROM host_info
      WHERE host_id = $hostId
      LIMIT 1"
  );
  $hostUserId = mysqli_fetch_assoc($q1)['user_id'];
$sql2 = "
  SELECT r.comment, u.full_name, r.review_date
    FROM reviews AS r
    JOIN users   AS u ON r.traveler_id = u.user_id
   WHERE r.host_id = '$hostUserId'
   ORDER BY r.review_date DESC
";
$res2 = mysqli_query($con, $sql2);
if (isset($_POST['submit_report'])) {
    $reportmessage     = mysqli_real_escape_string($con, $_POST['reportmessage']);
    $q3 = mysqli_query(
        $con,
        "SELECT user_id
           FROM host_info
          WHERE host_id = $hostId
          LIMIT 1"
      );
      $hostUserId = mysqli_fetch_assoc($q3)['user_id'];
    $sql3= "INSERT INTO reports (reporter_id, reported_id,message) values ('$user_id', '$hostUserId', '$reportmessage') ";
    mysqli_query($con, $sql3);
    header("Location: travelersearchhost.php?host_id=$hostId");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Host Profile</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="host.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="hostprofile">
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


    <!-- Main Content (Full Width) -->
    <div class="container-fluid" style="padding-top: 150px;">
        <div class="row mb-4">
            <div class="col-md-4 text-center">
                <?php
                if ($res && mysqli_num_rows($res) > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        $hostId   = (int)$row['host_id'];
                        $fullName = htmlspecialchars($row['full_name']);
                        $location = htmlspecialchars($row['city_name'] . ', ' . $row['country_name']);
                        $firstLang  = htmlspecialchars($row['first_language']);
                        $secondLang = htmlspecialchars($row['second_language']);
                        $languages  = $firstLang . ', ' . $secondLang;
                        $description = htmlspecialchars($row['description']);
                        $price = htmlspecialchars($row['tour_price_perday']);
                        $phone = htmlspecialchars($row['whatsapp_link']);
                        $picPath = htmlspecialchars($row['picture']);

                ?>
                        <img src="<?php echo "$picPath"; ?>" alt="Host Profile Image" class="img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
            </div>
            <div class="col-md-8">

                <p>Name: <?php echo "$fullName"; ?></p>
                <p>Location: <?php echo "$location"; ?></p>
                <p>Languages Spoken: <?php echo "$languages"; ?></p>
                <p>Hosting Preferences:<?php echo "$description"; ?></p>
                <?php
                        $offer = (bool) $row['offer_room'];
                ?>
                <p>Offers Room: <?= $offer ? 'Yes' : 'No' ?>

                    <?php if ($offer) { ?>
                        <a
                            href="viewroom.php?host_id=<?= (int)$row['host_id'] ?>"
                            class="btn btn-sm btn-light me-2">
                            View Rooms
                        </a>

                    <?php } ?>

                </p>


                <p>Cost: <?php echo "$price"; ?></p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mb-4 text-center">
            <?php 
            if(!$offer){ ?>
            <a href="requeststay.php?host_id=<?= $hostId ?>" class="btn btn-primary me-2">Request a Stay</a>
            <?php 
            }?>

            <a href="<?php echo "$phone" ?>" class="btn btn-success me-2">@ Chat</a>

            <a href="#" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#reportModal">Report</a>
        </div>
<?php
                    }
                }
?>

<!-- Reviews Section -->
<div class="mb-4">
    <h2>Traveler Reviews</h2>
    <div class="list-group">
        <div class="list-group-item">
            <?php 
            if ($res2 && mysqli_num_rows($res2) > 0) {
                while ($rev = mysqli_fetch_assoc($res2)) {
                  
                  echo '<p><strong>Traveler:</strong> <i>'.htmlspecialchars($rev['full_name']).'</i></p>';
                  echo '<p>'.htmlspecialchars($rev['comment']).'</p>';
                
                }
              } else {
                echo '<p class="text-muted">No reviews yet.</p>';
              }
              ?>
        </div>

    </div>
    <div class="text-center mt-3">

        <a href="#" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#reviewModal">Add Your Review</a>
    </div>
    <div class="text-center mt-3">

        <a href="searchhost.php" class="btn btn-primary">Return to search host page</a>
    </div>
</div>
    </div>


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

    <!-- REPORT MODAL -->
    <div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reportModalLabel">Report Issue</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Report form: just the message field -->
                    <form id="reportForm"method="post" action="">
                        <div class="mb-3">
                            <label for="reportMessage" class="form-label">Message:</label>
                            <textarea class="form-control" id="reportMessage" rows="4" placeholder="Describe the issue..." required name="reportmessage"></textarea>
                        </div>
                            <div class="text-end mb-3">
                            <button type="submit" class="btn btn-danger" form="reportForm"  name="submit_report">Submit Report</button>
                        
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ADD YOUR REVIEW MODAL -->
    <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reviewModalLabel">Add Your Review</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Review form: just the message field -->
                    <form id="reviewForm" method="post" action="">
                        <input type="hidden" name="host_id" value="<?= $hostId ?>">
                        <div class="mb-3">
                            <label for="reviewMessage" class="form-label">Message:</label>
                            <textarea
                                class="form-control"
                                id="reviewMessage"
                                name="review_message"
                                rows="4"
                                placeholder="Write your review..."
                                required></textarea>
                        </div>
                        <div class="text-end mb-3">
                            <button type="submit" name="submit_review" class="btn btn-primary">
                                Submit Review
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</body>

</html>