<?php

include "configuration.php";
session_start();


if (empty($_SESSION['id'])) {
  header('Location: login.php');
  exit();
}
$travelerId = (int)$_SESSION['id'];
if (!isset($_GET['request_id'])) {
  echo "No request specified.";
  exit();
}
$requestId = (int)$_GET['request_id'];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';
  if ($action === 'confirm') {
    mysqli_query($con, "
      UPDATE stay_requests
         SET request_status = 'confirmed'
       WHERE request_id = $requestId
    ");
  } elseif ($action === 'refund') {
    mysqli_query($con, "
      UPDATE payments
         SET refund_requested = '1'
       WHERE request_id = $requestId
        
    ");
     mysqli_query($con, "
      UPDATE stay_requests
         SET request_status = 'cancelled'
       WHERE request_id = $requestId
    ");
  }
  header('Location: travelerhomepage.php');
  exit();
}

$sql = "
  SELECT
    u.full_name    AS host_name,
    c.country_name,
    ci.city_name,
    r.arrival_date,
    r.leaving_date
  FROM stay_requests AS r
  JOIN host_info AS h  ON r.host_id = h.user_id
  JOIN users AS u  ON h.user_id = u.user_id
  LEFT JOIN countries AS c  ON h.country_id = c.country_id
  LEFT JOIN cities AS ci ON h.city_id = ci.city_id
  WHERE r.request_id  = $requestId
    AND r.traveler_id = $travelerId
  LIMIT 1
";
$res = mysqli_query($con, $sql) ;

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Confirm Stay &amp; Refund – Sindbad</title>

  <!-- Bootstrap CSS -->
  <link
  href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
  rel="stylesheet"
/>
<link rel="stylesheet" href="traveler.css" />


  
</head>
<body class="confirm-stay-page d-flex flex-column min-vh-100 " style="background: linear-gradient(to right, #0C4F86, #92C2D8);">

  <main class="flex-grow-1">
  <div class="container py-5">
    <?php 
                 if ($res && mysqli_num_rows($res) > 0) {
                while ($data = mysqli_fetch_assoc($res)) {
                ?>
     <div class="card mx-auto" style="max-width:600px; background: rgba(255,255,255,0.9);">
     <div class="card-body text-center">
      <h1 class="mb-4">Confirm Stay &amp; Refund</h1>

      <!-- Confirm Stay -->
      <div class="card inner-card">
        <div class="card-body text-start">
          <h5 class="card-title">Confirm Stay</h5>
          <p class="card-text"><strong>Host:</strong> <?= htmlspecialchars($data['host_name']) ?></p>
          <p class="card-text">
            <strong>Location:</strong>
            <?= htmlspecialchars($data['city_name'] . ', ' . $data['country_name']) ?>
          </p>
          <p class="card-text">
            <strong>Check-in:</strong>
            <?= date('F j, Y', strtotime($data['arrival_date'])) ?>
          </p>
          <p class="card-text">
            <strong>Check-out:</strong>
            <?= date('F j, Y', strtotime($data['leaving_date'])) ?>
          </p>
          <form method="POST" class="mt-3 text-end">
            <input type="hidden" name="action" value="confirm">
            <button type="submit" class="btn btn-success">
              Confirm Stay
            </button>
          </form>
        </div>
      </div>

      <!-- Request Refund -->
      <div class="card inner-card mt-4">
        <div class="card-body text-start">
          <h5 class="card-title">Request Refund</h5>
          <p class="card-text">
            If you need to cancel your stay, you can request a refund here.
          </p>
          <form method="POST" class="mt-3 text-end">
            <input type="hidden" name="action" value="refund">
            <button type="submit" class="btn btn-danger">
              Request Refund
            </button>
          </form>
          
        </div>
      </div>
      <a href="payandstay.php" class="btn btn-secondary btn-sm mt-3">Cancel</a>
     </div>
     <?php
                }
            }

     ?>
    </div>
  </div>
  </main>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
