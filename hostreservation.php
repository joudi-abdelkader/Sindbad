<?php
include "configuration.php";
session_start();

if (empty($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
include 'blocktraveler.php';
$user_id = (int)$_SESSION['id'];

if (isset($_POST['submit_report'])) {
    $reporterId   = $user_id;
    $reportedId   = (int)$_POST['reported_id'];
    $reportMessage = mysqli_real_escape_string($con, $_POST['reportmessage']);

    $sql3 = "
      INSERT INTO reports
        (reporter_id, reported_id, message)
      VALUES
        ($reporterId, $reportedId, '$reportMessage')
    ";
    mysqli_query($con, $sql3) or die(mysqli_error($con));
    header("Location: hostreservation.php");
    exit();
}

$sql = "
  SELECT
    r.traveler_id,           
    u.full_name,
    t.picture,
    r.arrival_date,
    r.leaving_date,
    r.request_status
  FROM stay_requests AS r
  JOIN traveler_info  AS t ON r.traveler_id = t.user_id
  JOIN users AS u ON t.user_id = u.user_id
  WHERE r.host_id = $user_id
    AND r.request_status IN ('accepted', 'confirmed')
  ORDER BY r.arrival_date DESC
";
$res = mysqli_query($con, $sql) or die(mysqli_error($con));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservations</title>
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="host.css">
</head>
<body class="reservation">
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
  
  <div class="reservation-container" style="padding-top: 150px";>
    <h1>Reservations</h1>

    <?php if ($res && mysqli_num_rows($res) > 0){
       while ($row = mysqli_fetch_assoc($res)){ 
       
          $picPath =htmlspecialchars($row['picture']);
          $name= htmlspecialchars($row['full_name']);
          $arrival =htmlspecialchars($row['arrival_date']);
          $leaving = htmlspecialchars($row['leaving_date']);
          $travelerId = (int)$row['traveler_id'];
        ?>
        <div class="card reservation-card mb-3 p-3 w-75 mx-auto">
          <div class="row align-items-center">
            <div class="col-md-8">
              <img
                src="<?= $picPath ?>"
                alt="Traveler Profile Image"
                class="img-fluid rounded-circle"
                style="width:100px; height:100px; object-fit:cover;"
              >
              <h5>Traveler <?= $name ?></h5>
              <p>
                Check-in <?= date('F j, Y', strtotime($arrival)) ?>
                | Check-out <?= date('F j, Y', strtotime($leaving)) ?>
              </p>
            </div>
            <div class="col-md-4 text-md-end text-center">
              <button
                class="btn btn-danger"
                data-bs-toggle="modal"
                data-bs-target="#reportModal"
                data-traveler-id="<?= $travelerId ?>"
              >
                Report
              </button>
              <button class="btn btn-success">@ Chat</button>
            </div>
          </div>
        </div>
      <?php
       }
    }?>

    <div class="text-center mt-4">
      <a href="hosthomepage.php" class="btn btn-primary">
        Back to home page
      </a>
    </div>
  </div>

  <!-- REPORT MODAL -->
  <div
    class="modal fade"
    id="reportModal"
    tabindex="-1"
    aria-labelledby="reportModalLabel"
    aria-hidden="true"
  >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="reportModalLabel">Report Issue</h5>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Close"
          ></button>
        </div>
        <div class="modal-body">
          <form id="reportForm" method="post" action="">
            <input
              type="hidden"
              name="reported_id"
              id="reported_id_input"
              value=""
            >
            <div class="mb-3">
              <label for="reportMessage" class="form-label">Message:</label>
              <textarea
                class="form-control"
                id="reportMessage"
                rows="4"
                placeholder="Describe the issue..."
                required
                name="reportmessage"
              ></textarea>
            </div>
            <div class="text-end mb-3">
              <button
                type="submit"
                class="btn btn-danger"
                form="reportForm"
                name="submit_report"
              >
                Submit Report
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS (with Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Pass traveler_id into hidden input when modal opens -->
  <script>
    var reportModal = document.getElementById('reportModal');
    reportModal.addEventListener('show.bs.modal', function (event) {
      var button     = event.relatedTarget;
      var travelerId = button.getAttribute('data-traveler-id');
      document.getElementById('reported_id_input').value = travelerId;
    });
  </script>
</body>
</html>
